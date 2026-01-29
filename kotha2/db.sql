-- Operation Blackout: Blume CTF Database Setup
-- --------------------------------------------------------

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `blume_ctf`
--
CREATE DATABASE IF NOT EXISTS `blume_ctf`;
USE `blume_ctf`;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `department` varchar(50) NOT NULL,
  `clearance_level` int(1) NOT NULL DEFAULT 1,
  `notes` text DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `username`, `password`, `full_name`, `department`, `clearance_level`, `notes`) VALUES
(1, 'admin_director', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', 'Regional Director', 'Executive', 5, 'SSH_KEY_LOCATION: /hidden/keys/hill_id_rsa'),

(101, 'g.fring', 'pollos_hermanos_v3', 'Gustavo Fring', 'Administration', 4, 'Do not contact directly. Handle via proxy.'),

(102, 'm.ehrmantraut', 'pimento_cheese', 'Mike Ehrmantraut', 'Security', 3, 'Head of legacy security operations.'),

(103, 'l.rodarte', 'stevia_packets', 'Lydia Rodarte-Quayle', 'Logistics', 3, 'Overseeing methylamine distribution grid.'),

(104, 'j.pinkman', 'magnets_bitch', 'Jesse Pinkman', 'Production', 1, 'Terminated. Surveillance active.'),

(105, 'w.white', 'blue_ice26', 'Walter White', 'Production', 1, 'Legacy_Pass_Reset_Pending. Account flagged for deletion.'),

(106, 't.salamanca', 'tight_tight_tight', 'Tuco Salamanca', 'Distribution', 1, 'Deceased. Record archived.');

--
-- Indexes for dumped tables
--

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=107;

COMMIT;