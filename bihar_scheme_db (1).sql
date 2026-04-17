-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 07:05 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bihar_scheme_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` int(11) NOT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `scheme_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `message` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `schemes`
--

CREATE TABLE `schemes` (
  `id` int(11) NOT NULL,
  `scheme_name` varchar(200) NOT NULL,
  `category` varchar(100) NOT NULL,
  `eligibility` text NOT NULL,
  `benefits` text NOT NULL,
  `documents` text NOT NULL,
  `apply_link` varchar(300) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `schemes`
--

INSERT INTO `schemes` (`id`, `scheme_name`, `category`, `eligibility`, `benefits`, `documents`, `apply_link`, `created_at`) VALUES
(1, 'Mukhyamantri Kanya Utthan Yojana', 'Women/Education', 'Girls who are residents of bihar and eligible as per scheme rules.', 'Financial assistance for education and empowerment.', 'Adhar card,residence certificate,Bank account,education certificate', 'https://serviceonline.bihar.gov.in/', '2026-01-20 12:54:15'),
(2, 'Student credit card scheme (Bihar)', 'Education/student', 'Bihar resident students who want higher education and meet scheme criteria.', 'Education loan support for higher studies.', 'Aadhar card,Residence Certificate,Education documents,Bank details', 'https://serviceonline.bihar.gov.in/', '2026-01-20 13:36:22'),
(3, 'Mukhyamantri Nishchay Swayam Sahayata Bhatta Yojana', 'Employment / Youth', 'Unemployed youth of Bihar as per scheme rules.', 'Financial assistance for skill development and job support.', 'Aadhar Card, Residence Certificate, Bank Account, Education Certificate', 'https://www.7nishchay-yuvaupmission.bihar.gov.in/', '2026-01-20 13:42:21'),
(4, 'Bihar Old Age Pension Scheme', 'Social Welfare', 'Senior citizens who are eligible as per government norms.', 'Monthly pension support.', 'Aadhar Card, Age Proof, Residence Certificate, Bank Passbook', 'https://serviceonline.bihar.gov.in/', '2026-01-20 13:45:38'),
(5, 'Bihar Farmer Support Scheme', 'Agriculture / Farmer', 'Farmers of Bihar as per scheme requirements.', 'Financial support and agriculture assistance.', 'Aadhar Card, Land Documents, Bank Account, Residence Proof', 'https://serviceonline.bihar.gov.in/', '2026-01-20 13:49:40'),
(6, 'Bihar Scholarship Scheme', 'Education', 'Students of Bihar eligible for scholarship based on category and marks.', ' Scholarship amount for education support.', 'Aadhar Card, Income Certificate, Caste Certificate, Bank Details', 'https://serviceonline.bihar.gov.in/', '2026-01-20 13:51:41'),
(7, 'Har Ghar Nal Ka Jal Yojana (Bihar)', 'Public Welfare / Water Supply', 'All households in Bihar are covered under this scheme. Rural and urban areas are included as per government planning.', 'Provides clean drinking water connection to every household through pipeline water supply.', 'Aadhar Card, Address Proof, Residence Certificate (if required), Mobile Number', 'https://serviceonline.bihar.gov.in/', '2026-01-20 14:32:43'),
(8, 'Bihar Free Bicycle Scheme', 'Education / Student', 'students studying in government schools in Bihar as per scheme rules.', 'Free bicycle provided to eligible students to support education and attendance.', 'Aadhar Card, School ID Card, Residence Certificate, Bank Details (if required)', 'https://serviceonline.bihar.gov.in/', '2026-01-21 12:31:41'),
(9, 'Bihar Electricity Subsidy Scheme', 'public welfare', 'Domestic electricity consumers of Bihar as per government norms.\r\n', 'Subsidy/relief in electricity bill for eligible households.', 'Electricity Consumer Number, Aadhar Card, Address Proof', 'https://state.bihar.gov.in/', '2026-01-21 12:34:01'),
(10, 'Bihar Labour Card Registration Scheme', 'Labour / Welfare', 'Construction workers and labourers working in Bihar.', 'Financial assistance, scholarship support, and welfare benefits.', 'Aadhar Card, Mobile Number, Bank Passbook, Address Proof, Worker Details', 'https://www.serviceonline.bihar.gov.in/', '2026-01-21 12:36:06'),
(11, 'Bihar PMAY (Housing) Awareness Scheme', 'Housing / Rural Development', 'Eligible families under housing criteria as per government guidelines.', 'Financial support for building a pucca house.', 'Aadhar Card, Residence Proof, Income Certificate, Bank Account', 'https://pmayg.nic.in/', '2026-01-21 12:38:06'),
(12, 'Bihar Ayushman Bharat Health Scheme.', 'health', 'Eligible families as per Ayushman Bharat criteria.', 'Free health insurance coverage up to defined limit for treatment.', 'Aadhar Card, Ayushman Card (if available), Family ID, Mobile Number', 'https://beneficiary.nha.gov.in/', '2026-01-21 12:40:29'),
(13, 'Mukhyamantri Balika Cycle Yojana (Bihar)', 'education / girls', 'Girl students studying in Bihar government schools who meet scheme eligibility rules.', 'Free bicycle support to encourage education and improve attendance.', 'Aadhar Card, School ID, Residence Certificate, Bank Details (if required)', 'https://www.pmuy.gov.in/', '2026-01-22 12:43:51'),
(14, 'Bihar Skill Development Program', 'Skill / Employment', 'Unemployed youth of Bihar who want to learn skills through training programs.', 'Skill training courses and better job opportunities.', 'Aadhar Card, Residence Certificate, Mobile Number, Education Certificate', 'https://state.bihar.gov.in/', '2026-01-22 12:45:30'),
(15, 'Bihar Ujjwala Yojana Awareness', 'Women / Gas Connection', 'Eligible families as per scheme rules (mainly women beneficiaries).', 'LPG gas connection support for clean cooking.', 'Aadhar Card, Ration Card, Address Proof, Mobile Number', 'https://www.pmuy.gov.in/', '2026-01-22 12:47:06'),
(16, 'Bihar free laptop yogana ', 'Education / Student', 'Resident in Bihar, Passed 10th or 12th, family income below limit.', 'Free laptop , Digital learning support ', 'Aadhaar card, Marksheet, Income certificate .', 'https://state.bihar.gov.in/', '2026-02-02 12:36:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`) VALUES
(1, 'raushan', 'admin@123', '12345'),
(2, 'banty', 'banty@gmail.com', '123456'),
(3, 'Debasis', 'ASD@gmail.com', '1234');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schemes`
--
ALTER TABLE `schemes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `schemes`
--
ALTER TABLE `schemes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
