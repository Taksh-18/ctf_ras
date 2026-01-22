
import os
import time
import datetime
import logging
import paramiko
import re
from sqlalchemy import create_engine, Column, Integer, String, Text, DateTime, ForeignKey
from sqlalchemy.orm import sessionmaker, declarative_base
from sqlalchemy.exc import SQLAlchemyError

# Configure Logging
logging.basicConfig(level=logging.INFO, format='%(asctime)s - %(message)s')
logger = logging.getLogger(__name__)

# --- CONFIGURATION ---
#  DB_URI = os.getenv("DB_URI", "sqlite:///CTFd/CTFd/ctfd.db")
# FORMAT: mysql+pymysql://<user>:<password>@<hostname>/<database_name>
DB_URI = os.getenv("DB_URI", "mysql+pymysql://ctfd:ctfd@db/ctfd")
SSH_KEY_PATH = os.getenv("SSH_KEY_PATH", "/root/.ssh/id_rsa")
SSH_USER = "root"
KING_FILE_PATH = "/root/king.txt"

POINTS_PER_TICK = 10 
TICK_INTERVAL = 60 

# --- DB SETUP ---
Base = declarative_base()

class Teams(Base):
    __tablename__ = "teams"
    id = Column(Integer, primary_key=True)
    name = Column(String(128))

class Awards(Base):
    __tablename__ = "awards"
    id = Column(Integer, primary_key=True)
    team_id = Column(Integer, ForeignKey("teams.id"))
    name = Column(String(80))
    description = Column(Text)
    date = Column(DateTime, default=datetime.datetime.utcnow)
    value = Column(Integer)
    category = Column(String(80))
    icon = Column(Text)

# We add the Challenges table to read targets
class Challenges(Base):
    __tablename__ = "challenges"
    id = Column(Integer, primary_key=True)
    name = Column(String(80))
    category = Column(String(80))
    connection_info = Column(Text) # This is where the IP is usually stored
    state = Column(String(80))     # 'visible' or 'hidden'

# Connect to DB
engine = create_engine(DB_URI, pool_pre_ping=True)  
Session = sessionmaker(bind=engine)

def get_targets_from_db(session):
    """
    Fetches all VISIBLE challenges with category 'KoTH'.
    Extracts IP addresses from the 'connection_info' field.
    """
    targets = []
    
    # 1. Query the DB
    challenges = session.query(Challenges).filter_by(
        category="KoTH", # Only look for KoTH challenges
        state="visible"  # Ignore hidden/unpublished challenges
    ).all()

    # 2. Extract IPs
    for chal in challenges:
        if not chal.connection_info:
            continue
            
        # Regex to find an IP address inside the connection info string
        # This handles inputs like "192.168.1.101" OR "nc 192.168.1.101 1337"
        ip_match = re.search(r'(\d{1,3}\.\d{1,3}\.\d{1,3}\.\d{1,3})', chal.connection_info)
        
        if ip_match:
            targets.append(ip_match.group(1))
        else:
            logger.warning(f"Challenge '{chal.name}' is KoTH but has no valid IP in Connection Info.")

    return list(set(targets)) # Remove duplicates

def get_king_id(ip):
    """Connects to VM and reads the numeric Team ID."""
    ssh = paramiko.SSHClient()
    ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
    
    try:
        key = paramiko.RSAKey.from_private_key_file(SSH_KEY_PATH)
        ssh.connect(ip, username=SSH_USER, pkey=key, timeout=3) # Low timeout to speed up checks
        
        stdin, stdout, stderr = ssh.exec_command(f"cat {KING_FILE_PATH}")
        content = stdout.read().decode('utf-8').strip()
        print(f"DEBUG: SSH CONTENT READ: '{content}'")
        
        if content.isdigit():
            return int(content)
        return None
            
    except Exception as e:
        # We suppress detailed errors here to keep logs clean for 100+ hosts
        logger.error(f"Failed to check {ip}: {e}") 
        return None
    finally:
        ssh.close()

def award_passive_income(session, team_id, ip):
    """Inserts a new Award row."""
    try:
        team = session.query(Teams).filter_by(id=team_id).first()
        if not team: return

        award = Awards(
            team_id=team.id,
            name="KoTH Control Bonus",
            description=f"Controlled {ip} for 1 minute",
            value=POINTS_PER_TICK,
            category="KoTH",
            date=datetime.datetime.utcnow(),
            icon="crown" 
        )
        session.add(award)
        session.commit()
        logger.info(f"Team {team_id} gets +{POINTS_PER_TICK} for {ip}")

    except SQLAlchemyError:
        session.rollback()

def game_loop():
    logger.info("Starting KoTH Referee (Dynamic DB Mode)...")
    
    while True:
        start_time = time.time()
        session = Session()
        
        # 1. Fetch Targets dynamically every minute
        # This allows you to add new boxes MID-GAME without restarting the script!
        targets = get_targets_from_db(session)
        
        if not targets:
            logger.warning("No visible KoTH challenges found in DB.")
        
        # 2. Check every machine
        for ip in targets:
            king_id = get_king_id(ip)
            if king_id:
                award_passive_income(session, king_id, ip)

        session.close()
        
        # 3. Smart Sleep
        elapsed = time.time() - start_time
        sleep_time = max(0, TICK_INTERVAL - elapsed)
        time.sleep(sleep_time)

if __name__ == "__main__":
    game_loop()