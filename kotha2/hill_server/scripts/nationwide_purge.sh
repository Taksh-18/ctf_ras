#!/bin/bash
# /root/scripts/nationwide_purge.sh

echo "INITIALIZING BLUME NATIONWIDE PURGE..."
sleep 2
echo "BYPASSING FIREWALLS..."
sleep 2
echo "DELETING USER DATA..."
sleep 2

# Check if user is root
if [ "$EUID" -ne 0 ]
  then echo "ERROR: ACCESS DENIED. ROOT PRIVILEGES REQUIRED."
  exit
fi

echo "SUCCESS. BLUME IS OFFLINE."
echo "FLAG{HEISENBERG_OWNER_OF_THE_HILL}"