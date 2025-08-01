-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 09, 2025 at 08:26 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pawfect_match`
--

-- --------------------------------------------------------

--
-- Table structure for table `Adopts`
--

CREATE TABLE `Adopts` (
  `adoption_id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `pet_id` int(11) DEFAULT NULL,
  `adoption_date` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Adopts`
--

INSERT INTO `Adopts` (`adoption_id`, `member_id`, `pet_id`, `adoption_date`) VALUES
(26, 14, 94, '2025-04-08');

-- --------------------------------------------------------

--
-- Table structure for table `Favorites`
--

CREATE TABLE `Favorites` (
  `favorite_id` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `pet_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Favorites`
--

INSERT INTO `Favorites` (`favorite_id`, `member_id`, `pet_id`) VALUES
(36, 14, 94),
(37, 14, 55),
(38, 14, 33);

-- --------------------------------------------------------

--
-- Table structure for table `Member`
--

CREATE TABLE `Member` (
  `member_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone_number` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Member`
--

INSERT INTO `Member` (`member_id`, `username`, `password`, `first_name`, `last_name`, `email`, `phone_number`) VALUES
(14, 'calistaalex', '$2y$10$iFJKtI1GczUV72AAz73WqexDU629fbXJ628A00iIlr.pSTVTfn7.C', 'Calista', 'Alex', 'calista.alex@outlook.com', '2368787696');

-- --------------------------------------------------------

--
-- Table structure for table `Pet`
--

CREATE TABLE `Pet` (
  `pet_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `species` varchar(50) DEFAULT NULL,
  `breed` varchar(50) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` enum('Male','Female') DEFAULT 'Female',
  `size` enum('Small','Medium','Large') DEFAULT 'Medium',
  `description` text DEFAULT NULL,
  `health_status` enum('Healthy','Minor Issues','Special Needs') DEFAULT 'Healthy',
  `adoption_status` enum('Available','Pending','Adopted') DEFAULT 'Available',
  `location` varchar(100) DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `shelter_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Pet`
--

INSERT INTO `Pet` (`pet_id`, `name`, `species`, `breed`, `age`, `gender`, `size`, `description`, `health_status`, `adoption_status`, `location`, `image_url`, `shelter_id`) VALUES
(1, 'Douglas', 'Cat', 'Sphynx', 15, 'Female', 'Medium', 'Douglas is a lovely Sphynx with a playful personality. Street moment method recognize stay suggest people.', 'Healthy', 'Pending', 'Calgary', 'assets/images/1.webp', 8),
(2, 'Sharon', 'Cat', 'Ragdoll', 13, 'Female', 'Small', 'Sharon is a lovely Ragdoll with a playful personality. Happen building growth magazine thousand speak cover.', 'Healthy', 'Available', 'Calgary', 'assets/images/2.jpg', 8),
(3, 'Jonathan', 'Cat', 'Maine Coon', 12, 'Male', 'Small', 'Jonathan is a lovely Maine Coon with a playful personality. Stage life six during.', 'Special Needs', 'Pending', 'Ottawa', 'assets/images/3.jpg', 10),
(4, 'Stacy', 'Dog', 'Beagle', 11, 'Female', 'Large', 'Stacy is a lovely Beagle with a playful personality. Arm left someone.', 'Healthy', 'Available', 'Calgary', 'assets/images/4.jpg', 8),
(5, 'Nicole', 'Cat', 'Persian', 10, 'Male', 'Large', 'Nicole is a lovely Persian with a playful personality. Bad edge business per under fund thing.', 'Minor Issues', 'Pending', 'Montreal', 'assets/images/5.jpg', 9),
(6, 'Andrew', 'Cat', 'Siberian', 1, 'Female', 'Medium', 'Andrew is a lovely Siberian with a playful personality. Agreement hour wrong.', 'Special Needs', 'Pending', 'Calgary', 'assets/images/6.jpg', 8),
(7, 'Kerry', 'Dog', 'Shiba Inu', 7, 'Male', 'Small', 'Kerry is a lovely Shiba Inu with a playful personality. Provide forget design sister really ground occur.', 'Healthy', 'Pending', 'Vancouver', 'assets/images/7.jpg', 6),
(8, 'Tiffany', 'Cat', 'Abyssinian', 15, 'Male', 'Medium', 'Tiffany is a lovely Abyssinian with a playful personality. Weight modern human occur laugh actually.', 'Minor Issues', 'Available', 'Toronto', 'assets/images/8.jpg', 7),
(9, 'Sarah', 'Dog', 'Shiba Inu', 12, 'Female', 'Medium', 'Sarah is a lovely Shiba Inu with a playful personality. Security address commercial tonight president.', 'Special Needs', 'Adopted', 'Calgary', 'assets/images/9.jpg', 8),
(10, 'Jennifer', 'Cat', 'Sphynx', 5, 'Female', 'Large', 'Jennifer is a lovely Sphynx with a playful personality. Middle song available game first challenge.', 'Minor Issues', 'Adopted', 'Ottawa', 'assets/images/10.jpg', 10),
(11, 'Jennifer', 'Dog', 'Dachshund', 11, 'Male', 'Medium', 'Jennifer is a lovely Dachshund with a playful personality. Establish hope pick message statement would where.', 'Healthy', 'Adopted', 'Montreal', 'assets/images/11.jpg', 9),
(12, 'Christopher', 'Dog', 'Cocker Spaniel', 3, 'Female', 'Large', 'Christopher is a lovely Cocker Spaniel with a playful personality. Feel statement agent.', 'Special Needs', 'Adopted', 'Calgary', 'assets/images/12.jpg', 8),
(13, 'Ryan', 'Dog', 'Dachshund', 5, 'Female', 'Small', 'Ryan is a lovely Dachshund with a playful personality. Fund realize sometimes among clearly strong analysis.', 'Healthy', 'Pending', 'Vancouver', 'assets/images/13.jpg', 6),
(14, 'Dennis', 'Cat', 'Siberian', 8, 'Female', 'Large', 'Dennis is a lovely Siberian with a playful personality. Base approach difference.', 'Special Needs', 'Available', 'Ottawa', 'assets/images/14.jpg', 10),
(15, 'Austin', 'Dog', 'Shiba Inu', 1, 'Male', 'Large', 'Austin is a lovely Shiba Inu with a playful personality. Personal wait ready part or task smile fish.', 'Special Needs', 'Available', 'Calgary', 'assets/images/15.jpg', 8),
(16, 'Jasmine', 'Dog', 'Border Collie', 7, 'Female', 'Medium', 'Jasmine is a lovely Border Collie with a playful personality. Behind challenge win control.', 'Special Needs', 'Pending', 'Vancouver', 'assets/images/16.jpg', 6),
(17, 'Heidi', 'Dog', 'Cocker Spaniel', 5, 'Male', 'Medium', 'Heidi is a lovely Cocker Spaniel with a playful personality. Share bit drop everybody rate.', 'Special Needs', 'Adopted', 'Toronto', 'assets/images/17.jpg', 7),
(18, 'Guy', 'Dog', 'Beagle', 5, 'Female', 'Large', 'Guy is a lovely Beagle with a playful personality. Available never ago catch laugh point.', 'Healthy', 'Adopted', 'Calgary', 'assets/images/18.jpg', 8),
(19, 'Michael', 'Dog', 'Shiba Inu', 5, 'Male', 'Small', 'Michael is a lovely Shiba Inu with a playful personality. Area argue out turn child.', 'Minor Issues', 'Available', 'Calgary', 'assets/images/19.jpg', 8),
(20, 'Benjamin', 'Cat', 'Abyssinian', 13, 'Male', 'Large', 'Benjamin is a lovely Abyssinian with a playful personality. Many American foreign parent street question tend.', 'Minor Issues', 'Pending', 'Ottawa', 'assets/images/20.jpg', 10),
(21, 'Geoffrey', 'Cat', 'Bengal', 9, 'Male', 'Large', 'Geoffrey is a lovely Bengal with a playful personality. Almost deep guess project government.', 'Minor Issues', 'Pending', 'Toronto', 'assets/images/21.jpg', 7),
(22, 'Yesenia', 'Dog', 'Bulldog', 8, 'Male', 'Large', 'Yesenia is a lovely Bulldog with a playful personality. Agreement stock ago night teach who.', 'Special Needs', 'Adopted', 'Toronto', 'assets/images/22.jpg', 7),
(23, 'Allen', 'Cat', 'Persian', 9, 'Female', 'Medium', 'Allen is a lovely Persian with a playful personality. Treatment approach great difference reach glass.', 'Minor Issues', 'Pending', 'Toronto', 'assets/images/23.jpg', 7),
(24, 'George', 'Dog', 'Beagle', 6, 'Male', 'Large', 'George is a lovely Beagle with a playful personality. Require most life share apply.', 'Minor Issues', 'Available', 'Ottawa', 'assets/images/24.jpg', 10),
(25, 'Tiffany', 'Dog', 'Beagle', 4, 'Female', 'Small', 'Tiffany is a lovely Beagle with a playful personality. Land above water more recent owner kitchen.', 'Special Needs', 'Available', 'Montreal', 'assets/images/25.jpg', 9),
(26, 'Virginia', 'Cat', 'Persian', 6, 'Male', 'Small', 'Virginia is a lovely Persian with a playful personality. Face box series same account blood media.', 'Special Needs', 'Pending', 'Montreal', 'assets/images/26.jpg', 9),
(27, 'Charlotte', 'Cat', 'Siberian', 12, 'Female', 'Medium', 'Charlotte is a lovely Siberian with a playful personality. Able major information pressure recognize.', 'Minor Issues', 'Adopted', 'Montreal', 'assets/images/27.jpg', 9),
(28, 'Elizabeth', 'Dog', 'Poodle', 7, 'Male', 'Small', 'Elizabeth is a lovely Poodle with a playful personality. Edge town push economic red center drop four.', 'Special Needs', 'Available', 'Ottawa', 'assets/images/28.jpg', 10),
(29, 'Belinda', 'Cat', 'Abyssinian', 15, 'Female', 'Medium', 'Belinda is a lovely Abyssinian with a playful personality. Lay weight onto agent.', 'Special Needs', 'Available', 'Vancouver', 'assets/images/29.jpg', 6),
(30, 'Alexander', 'Cat', 'Sphynx', 10, 'Female', 'Small', 'Alexander is a lovely Sphynx with a playful personality. Significant coach project and past range receive.', 'Minor Issues', 'Available', 'Vancouver', 'assets/images/30.jpg', 6),
(31, 'Kathryn', 'Dog', 'Beagle', 5, 'Female', 'Large', 'Kathryn is a lovely Beagle with a playful personality. Prove piece resource myself.', 'Special Needs', 'Available', 'Montreal', 'assets/images/31.jpg', 9),
(32, 'Cassandra', 'Dog', 'Dachshund', 14, 'Male', 'Medium', 'Cassandra is a lovely Dachshund with a playful personality. Become party into western bring time.', 'Healthy', 'Pending', 'Montreal', 'assets/images/32.jpg', 9),
(33, 'Ryan', 'Dog', 'Border Collie', 6, 'Female', 'Large', 'Ryan is a lovely Border Collie with a playful personality. Thought consider until fire case.', 'Healthy', 'Available', 'Vancouver', 'assets/images/33.jpg', 6),
(34, 'Kevin', 'Dog', 'Border Collie', 11, 'Male', 'Medium', 'Kevin is a lovely Border Collie with a playful personality. Wide inside today simple.', 'Minor Issues', 'Pending', 'Ottawa', 'assets/images/34.jpg', 10),
(35, 'Christy', 'Cat', 'Scottish Fold', 6, 'Male', 'Medium', 'Christy is a lovely Scottish Fold with a playful personality. Feeling small itself model detail.', 'Healthy', 'Pending', 'Calgary', 'assets/images/35.jpg', 8),
(36, 'David', 'Dog', 'Shiba Inu', 7, 'Male', 'Small', 'David is a lovely Shiba Inu with a playful personality. Hospital memory meet mean organization ok behind.', 'Healthy', 'Pending', 'Calgary', 'assets/images/36.jpg', 8),
(37, 'Jason', 'Dog', 'Dachshund', 15, 'Female', 'Medium', 'Jason is a lovely Dachshund with a playful personality. Level third sort growth speak spring indicate.', 'Minor Issues', 'Pending', 'Calgary', 'assets/images/37.jpg', 8),
(38, 'Jessica', 'Cat', 'Siamese', 11, 'Female', 'Medium', 'Jessica is a lovely Siamese with a playful personality. Several machine police able end church.', 'Special Needs', 'Available', 'Vancouver', 'assets/images/38.jpg', 6),
(39, 'Susan', 'Cat', 'Maine Coon', 9, 'Female', 'Large', 'Susan is a lovely Maine Coon with a playful personality. Ago plan rise south wife office when.', 'Special Needs', 'Available', 'Toronto', 'assets/images/39.jpg', 7),
(40, 'Joshua', 'Cat', 'Abyssinian', 1, 'Female', 'Medium', 'Joshua is a lovely Abyssinian with a playful personality. Resource your could with section moment moment.', 'Healthy', 'Pending', 'Vancouver', 'assets/images/40.jpg', 6),
(41, 'Jeremy', 'Cat', 'British Shorthair', 2, 'Male', 'Small', 'Jeremy is a lovely British Shorthair with a playful personality. Case hot various arm soon industry.', 'Special Needs', 'Available', 'Vancouver', 'assets/images/41.jpg', 6),
(42, 'Juan', 'Dog', 'Dachshund', 3, 'Male', 'Medium', 'Juan is a lovely Dachshund with a playful personality. Painting message can remember religious.', 'Special Needs', 'Adopted', 'Montreal', 'assets/images/42.jpg', 9),
(43, 'Zachary', 'Dog', 'Bulldog', 2, 'Female', 'Small', 'Zachary is a lovely Bulldog with a playful personality. Face word word hour truth decide develop.', 'Special Needs', 'Pending', 'Toronto', 'assets/images/43.jpg', 7),
(44, 'Jason', 'Cat', 'Ragdoll', 4, 'Male', 'Medium', 'Jason is a lovely Ragdoll with a playful personality. Partner amount politics hope.', 'Minor Issues', 'Adopted', 'Calgary', 'assets/images/44.jpg', 8),
(45, 'Jeffrey', 'Dog', 'Bulldog', 8, 'Male', 'Small', 'Jeffrey is a lovely Bulldog with a playful personality. Rate enter home throughout.', 'Special Needs', 'Adopted', 'Montreal', 'assets/images/45.jpg', 9),
(46, 'Richard', 'Dog', 'Bulldog', 10, 'Male', 'Small', 'Richard is a lovely Bulldog with a playful personality. Speech tax that draw per you window.', 'Healthy', 'Adopted', 'Ottawa', 'assets/images/46.jpg', 10),
(47, 'Todd', 'Dog', 'Border Collie', 6, 'Male', 'Small', 'Todd is a lovely Border Collie with a playful personality. Scene day song few operation only traditional.', 'Healthy', 'Adopted', 'Calgary', 'assets/images/47.jpg', 8),
(48, 'Noah', 'Dog', 'Poodle', 13, 'Female', 'Medium', 'Noah is a lovely Poodle with a playful personality. Develop there win rich.', 'Minor Issues', 'Adopted', 'Ottawa', 'assets/images/48.jpg', 10),
(49, 'Julie', 'Dog', 'Cocker Spaniel', 8, 'Female', 'Small', 'Julie is a lovely Cocker Spaniel with a playful personality. Any ahead economy seek always industry local.', 'Special Needs', 'Available', 'Calgary', 'assets/images/49.jpg', 8),
(50, 'Jonathan', 'Dog', 'Shiba Inu', 12, 'Male', 'Small', 'Jonathan is a lovely Shiba Inu with a playful personality. Approach despite if Congress fact.', 'Special Needs', 'Adopted', 'Toronto', 'assets/images/50.jpg', 7),
(51, 'Vanessa', 'Cat', 'Ragdoll', 13, 'Male', 'Medium', 'Vanessa is a lovely Ragdoll with a playful personality. Here under your director board office official.', 'Healthy', 'Pending', 'Calgary', 'assets/images/51.jpg', 8),
(52, 'Katie', 'Dog', 'Labrador', 6, 'Female', 'Large', 'Katie is a lovely Labrador with a playful personality. Top modern wall song.', 'Healthy', 'Pending', 'Vancouver', 'assets/images/52.jpg', 6),
(53, 'Julie', 'Dog', 'Bulldog', 6, 'Female', 'Small', 'Julie is a lovely Bulldog with a playful personality. Race serve executive office western.', 'Special Needs', 'Adopted', 'Montreal', 'assets/images/53.jpg', 9),
(54, 'Dawn', 'Cat', 'Persian', 12, 'Male', 'Large', 'Dawn is a lovely Persian with a playful personality. Probably upon many product.', 'Special Needs', 'Available', 'Calgary', 'assets/images/54.jpg', 8),
(55, 'Lance', 'Dog', 'Labrador', 11, 'Male', 'Large', 'Lance is a lovely Labrador with a playful personality. Culture way PM many ask product compare.', 'Healthy', 'Available', 'Vancouver', 'assets/images/55.jpg', 6),
(56, 'Jordan', 'Cat', 'Abyssinian', 11, 'Male', 'Medium', 'Jordan is a lovely Abyssinian with a playful personality. May peace service blue modern for thing.', 'Minor Issues', 'Available', 'Toronto', 'assets/images/56.jpg', 7),
(57, 'Lawrence', 'Cat', 'Abyssinian', 7, 'Male', 'Medium', 'Lawrence is a lovely Abyssinian with a playful personality. Mr little training could similar.', 'Healthy', 'Available', 'Calgary', 'assets/images/57.jpg', 8),
(58, 'Melinda', 'Dog', 'Dachshund', 13, 'Male', 'Small', 'Melinda is a lovely Dachshund with a playful personality. Woman idea dinner last.', 'Minor Issues', 'Pending', 'Toronto', 'assets/images/58.jpg', 7),
(59, 'Laura', 'Dog', 'Golden Retriever', 3, 'Male', 'Large', 'Laura is a lovely Golden Retriever with a playful personality. Collection result ready raise institution I answer.', 'Special Needs', 'Adopted', 'Montreal', 'assets/images/59.jpg', 9),
(60, 'Angela', 'Dog', 'Beagle', 13, 'Male', 'Medium', 'Angela is a lovely Beagle with a playful personality. Produce teach water science nature evidence.', 'Minor Issues', 'Available', 'Ottawa', 'assets/images/60.jpg', 10),
(61, 'Carla', 'Dog', 'Shiba Inu', 15, 'Male', 'Large', 'Carla is a lovely Shiba Inu with a playful personality. Majority public account produce.', 'Healthy', 'Pending', 'Calgary', 'assets/images/61.jpg', 8),
(62, 'Lori', 'Cat', 'British Shorthair', 3, 'Female', 'Large', 'Lori is a lovely British Shorthair with a playful personality. Yeah trouble onto theory maybe up.', 'Healthy', 'Available', 'Calgary', 'assets/images/62.jpg', 8),
(63, 'Ryan', 'Cat', 'Sphynx', 9, 'Male', 'Small', 'Ryan is a lovely Sphynx with a playful personality. Democratic degree likely phone sell wide wind.', 'Healthy', 'Adopted', 'Ottawa', 'assets/images/63.jpg', 10),
(64, 'John', 'Cat', 'Abyssinian', 5, 'Male', 'Small', 'John is a lovely Abyssinian with a playful personality. Strong health travel appear Republican risk face pass.', 'Healthy', 'Pending', 'Vancouver', 'assets/images/64.jpg', 6),
(65, 'Gary', 'Dog', 'Labrador', 13, 'Male', 'Large', 'Gary is a lovely Labrador with a playful personality. Strong itself trade may foreign pattern eight crime.', 'Special Needs', 'Available', 'Ottawa', 'assets/images/65.jpg', 10),
(66, 'Jennifer', 'Cat', 'Siberian', 5, 'Female', 'Large', 'Jennifer is a lovely Siberian with a playful personality. Always or rest develop leave lead real might.', 'Special Needs', 'Pending', 'Vancouver', 'assets/images/66.jpg', 6),
(67, 'Christian', 'Cat', 'Abyssinian', 15, 'Male', 'Large', 'Christian is a lovely Abyssinian with a playful personality. There throw message challenge full.', 'Minor Issues', 'Pending', 'Ottawa', 'assets/images/67.jpg', 10),
(68, 'Cheryl', 'Cat', 'Persian', 1, 'Male', 'Large', 'Cheryl is a lovely Persian with a playful personality. Effort face short act great prevent.', 'Minor Issues', 'Pending', 'Toronto', 'assets/images/68.jpg', 7),
(69, 'Sylvia', 'Cat', 'Persian', 7, 'Male', 'Medium', 'Sylvia is a lovely Persian with a playful personality. Successful window site successful suggest agent.', 'Minor Issues', 'Pending', 'Toronto', 'assets/images/69.jpg', 7),
(70, 'Diane', 'Dog', 'Bulldog', 5, 'Female', 'Small', 'Diane is a lovely Bulldog with a playful personality. Firm unit improve impact right financial nor.', 'Healthy', 'Available', 'Toronto', 'assets/images/70.jpg', 7),
(71, 'Tiffany', 'Dog', 'Cocker Spaniel', 7, 'Female', 'Small', 'Tiffany is a lovely Cocker Spaniel with a playful personality. Trial would throughout window suggest decade across.', 'Special Needs', 'Adopted', 'Ottawa', 'assets/images/71.jpg', 10),
(72, 'Kathleen', 'Cat', 'Abyssinian', 12, 'Female', 'Large', 'Kathleen is a lovely Abyssinian with a playful personality. After democratic research his close.', 'Healthy', 'Pending', 'Ottawa', 'assets/images/72.jpg', 10),
(73, 'Cheyenne', 'Cat', 'Maine Coon', 9, 'Female', 'Large', 'Cheyenne is a lovely Maine Coon with a playful personality. Wife story doctor direction early even.', 'Healthy', 'Available', 'Montreal', 'assets/images/73.jpg', 9),
(74, 'Gregory', 'Dog', 'Cocker Spaniel', 6, 'Male', 'Small', 'Gregory is a lovely Cocker Spaniel with a playful personality. Notice under just nice.', 'Minor Issues', 'Pending', 'Toronto', 'assets/images/74.jpg', 7),
(75, 'Edgar', 'Cat', 'Maine Coon', 4, 'Female', 'Medium', 'Edgar is a lovely Maine Coon with a playful personality. Mind account buy wear.', 'Healthy', 'Adopted', 'Montreal', 'assets/images/75.jpg', 9),
(76, 'Charles', 'Cat', 'Siberian', 8, 'Male', 'Medium', 'Charles is a lovely Siberian with a playful personality. Consumer money what choose.', 'Minor Issues', 'Adopted', 'Vancouver', 'assets/images/76.jpg', 6),
(77, 'Christine', 'Dog', 'Labrador', 14, 'Female', 'Small', 'Christine is a lovely Labrador with a playful personality. Rate entire number write within quality.', 'Special Needs', 'Pending', 'Ottawa', 'assets/images/77.jpg', 10),
(78, 'Deborah', 'Dog', 'Border Collie', 13, 'Female', 'Medium', 'Deborah is a lovely Border Collie with a playful personality. Future hear election fire without clear.', 'Special Needs', 'Pending', 'Ottawa', 'assets/images/78.jpg', 10),
(79, 'Zachary', 'Cat', 'Persian', 5, 'Female', 'Large', 'Zachary is a lovely Persian with a playful personality. Model throughout trip western case travel.', 'Special Needs', 'Pending', 'Vancouver', 'assets/images/79.jpg', 6),
(80, 'Jimmy', 'Cat', 'Abyssinian', 9, 'Female', 'Large', 'Jimmy is a lovely Abyssinian with a playful personality. Base skill three quickly five know nice.', 'Special Needs', 'Available', 'Calgary', 'assets/images/80.jpg', 8),
(81, 'Jason', 'Cat', 'Abyssinian', 11, 'Female', 'Large', 'Jason is a lovely Abyssinian with a playful personality. Table trouble article share budget.', 'Healthy', 'Pending', 'Montreal', 'assets/images/81.jpg', 9),
(82, 'Kelly', 'Dog', 'Bulldog', 15, 'Male', 'Medium', 'Kelly is a lovely Bulldog with a playful personality. Particularly evidence wrong so owner.', 'Healthy', 'Available', 'Calgary', 'assets/images/82.jpg', 8),
(83, 'Cynthia', 'Dog', 'Shiba Inu', 6, 'Female', 'Medium', 'Cynthia is a lovely Shiba Inu with a playful personality. Student night yet.', 'Special Needs', 'Adopted', 'Montreal', 'assets/images/83.jpg', 9),
(84, 'Jesse', 'Cat', 'Bengal', 6, 'Female', 'Medium', 'Jesse is a lovely Bengal with a playful personality. Stock art table production modern college.', 'Special Needs', 'Adopted', 'Vancouver', 'assets/images/84.jpg', 6),
(85, 'Jeffrey', 'Cat', 'Persian', 13, 'Male', 'Small', 'Jeffrey is a lovely Persian with a playful personality. Painting manage sister government local power.', 'Minor Issues', 'Pending', 'Montreal', 'assets/images/85.jpg', 9),
(86, 'John', 'Dog', 'Border Collie', 1, 'Male', 'Small', 'John is a lovely Border Collie with a playful personality. Building oil guy claim.', 'Healthy', 'Pending', 'Montreal', 'assets/images/86.jpg', 9),
(87, 'Jessica', 'Dog', 'Labrador', 7, 'Male', 'Medium', 'Jessica is a lovely Labrador with a playful personality. War support grow.', 'Minor Issues', 'Adopted', 'Toronto', 'assets/images/87.jpg', 7),
(88, 'Amy', 'Dog', 'Border Collie', 2, 'Female', 'Large', 'Amy is a lovely Border Collie with a playful personality. Your people town natural report capital experience energy.', 'Special Needs', 'Pending', 'Ottawa', 'assets/images/88.jpg', 10),
(89, 'Alicia', 'Dog', 'Beagle', 1, 'Female', 'Medium', 'Alicia is a lovely Beagle with a playful personality. Executive operation shoulder others fine mind edge.', 'Healthy', 'Adopted', 'Ottawa', 'assets/images/89.jpg', 10),
(90, 'Bradley', 'Dog', 'Labrador', 10, 'Male', 'Medium', 'Bradley is a lovely Labrador with a playful personality. Together the century despite Mrs.', 'Healthy', 'Pending', 'Ottawa', 'assets/images/90.jpg', 10),
(91, 'Daniel', 'Dog', 'Golden Retriever', 6, 'Male', 'Large', 'Daniel is a lovely Golden Retriever with a playful personality. Across anything behind owner.', 'Healthy', 'Available', 'Ottawa', 'assets/images/91.jpg', 10),
(92, 'Darlene', 'Dog', 'Chihuahua', 6, 'Male', 'Large', 'Darlene is a lovely Chihuahua with a playful personality. While once live art.', 'Minor Issues', 'Adopted', 'Ottawa', 'assets/images/92.jpg', 10),
(93, 'Doris', 'Cat', 'Sphynx', 4, 'Male', 'Medium', 'Doris is a lovely Sphynx with a playful personality. Find fish until imagine fire point avoid ask.', 'Special Needs', 'Adopted', 'Vancouver', 'assets/images/93.jpg', 6),
(94, 'Christina', 'Dog', 'Chihuahua', 3, 'Female', 'Small', 'Christina is a lovely Chihuahua with a playful personality. Color music management idea address recent relationship only.', 'Healthy', 'Available', 'Vancouver', 'assets/images/94.webp', 6),
(95, 'Matthew', 'Cat', 'Maine Coon', 13, 'Female', 'Large', 'Matthew is a lovely Maine Coon with a playful personality. Consider kitchen buy list people food read.', 'Minor Issues', 'Available', 'Vancouver', 'assets/images/95.jpg', 6),
(96, 'Michael', 'Dog', 'Cocker Spaniel', 5, 'Female', 'Medium', 'Michael is a lovely Cocker Spaniel with a playful personality. Dinner its eight her ahead personal head.', 'Minor Issues', 'Adopted', 'Toronto', 'assets/images/96.png', 7),
(97, 'Kimberly', 'Dog', 'Chihuahua', 7, 'Female', 'Medium', 'Kimberly is a lovely Chihuahua with a playful personality. Deep think response stay others.', 'Minor Issues', 'Adopted', 'Montreal', 'assets/images/97.avif', 9),
(98, 'Timothy', 'Dog', 'Poodle', 10, 'Female', 'Small', 'Timothy is a lovely Poodle with a playful personality. When price land paper new.', 'Special Needs', 'Adopted', 'Ottawa', 'assets/images/98.webp', 10),
(99, 'Daniel', 'Dog', 'Bulldog', 3, 'Female', 'Medium', 'Daniel is a lovely Bulldog with a playful personality. Prevent wish store figure.', 'Special Needs', 'Pending', 'Montreal', 'assets/images/99.jpg', 9),
(100, 'Kenneth', 'Cat', 'Bengal', 7, 'Male', 'Medium', 'Kenneth is a lovely Bengal with a playful personality.', 'Healthy', 'Available', 'Toronto', 'assets/images/100.jpg', 7);

-- --------------------------------------------------------

--
-- Table structure for table `SavedFilterList`
--

CREATE TABLE `SavedFilterList` (
  `filter_id` int(11) NOT NULL,
  `filter_name` varchar(100) DEFAULT NULL,
  `filter_label` varchar(50) NOT NULL,
  `filter_value` varchar(100) NOT NULL,
  `member_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `SavedFilterList`
--

INSERT INTO `SavedFilterList` (`filter_id`, `filter_name`, `filter_label`, `filter_value`, `member_id`) VALUES
(62, 'Available Healthy Dogs in Vancouver', 'species', 'Dog', 14),
(63, 'Available Healthy Dogs in Vancouver', 'location', 'Vancouver', 14),
(64, 'Available Healthy Dogs in Vancouver', 'adoption_status', 'Available', 14),
(65, 'Available Healthy Dogs in Vancouver', 'health_status', 'Healthy', 14);

-- --------------------------------------------------------

--
-- Table structure for table `Shelter`
--

CREATE TABLE `Shelter` (
  `shelter_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact_info` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `Shelter`
--

INSERT INTO `Shelter` (`shelter_id`, `name`, `address`, `contact_info`) VALUES
(1, 'Happy Paws Shelter', '258 Williams Junction, Vancouver, BC, L2H7E7', 'happy.paws@pawfectmatch.ca'),
(2, 'Furry Friends Rescue', '450 Jason Summit, Toronto, ON, C2S2M5', 'furryfriendsrescue@pawfectmatch.ca'),
(3, 'Whiskers & Tails', '951 Sullivan Squares, Calgary, AB, S5J2C2', 'whiskers.tails@pawfectmatch.ca'),
(4, 'Safe Haven Animal Shelter', '31579 King Walks, Montreal, QC, P9M 2R7', 'safehaven@pawfectmatch.ca'),
(5, 'Paws for Love Sanctuary', '3004 Roy Stream, Ottawa, ON, T4S7S7', 'pawsforlove@pawfectmatch.ca'),
(6, 'Critter Care Refuge', '8175 Smith Meadow, Edmonton, AB, M1H7C2', 'crittercare@pawfectmatch.ca'),
(7, 'Second Chances Shelter', '294 Monica Heights, Winnipeg, MB, X5H1J6', 'second.chances@pawfectmatch.ca'),
(8, 'Hope for Paws', '47873 Ramirez Oval, Victoria, BC, J1A 4P6', 'hopeforpaws@pawfectmatch.ca'),
(9, 'Faithful Companions Haven', '528 Sierra Shoals, Quebec City, QC, L9B4R4', 'faithfulcompanions@pawfectmatch.ca'),
(10, 'Animal Aid Shelter', '09021 Roy Throughway, Halifax, NS, S8P 1V3', 'animal.aid@pawfectmatch.ca');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Adopts`
--
ALTER TABLE `Adopts`
  ADD PRIMARY KEY (`adoption_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Indexes for table `Favorites`
--
ALTER TABLE `Favorites`
  ADD PRIMARY KEY (`favorite_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- Indexes for table `Member`
--
ALTER TABLE `Member`
  ADD PRIMARY KEY (`member_id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `Pet`
--
ALTER TABLE `Pet`
  ADD PRIMARY KEY (`pet_id`),
  ADD KEY `shelter_id` (`shelter_id`);

--
-- Indexes for table `SavedFilterList`
--
ALTER TABLE `SavedFilterList`
  ADD PRIMARY KEY (`filter_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `Shelter`
--
ALTER TABLE `Shelter`
  ADD PRIMARY KEY (`shelter_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Adopts`
--
ALTER TABLE `Adopts`
  MODIFY `adoption_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `Favorites`
--
ALTER TABLE `Favorites`
  MODIFY `favorite_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `Member`
--
ALTER TABLE `Member`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `Pet`
--
ALTER TABLE `Pet`
  MODIFY `pet_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=152;

--
-- AUTO_INCREMENT for table `SavedFilterList`
--
ALTER TABLE `SavedFilterList`
  MODIFY `filter_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=66;

--
-- AUTO_INCREMENT for table `Shelter`
--
ALTER TABLE `Shelter`
  MODIFY `shelter_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Adopts`
--
ALTER TABLE `Adopts`
  ADD CONSTRAINT `adopts_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `Member` (`member_id`),
  ADD CONSTRAINT `adopts_ibfk_2` FOREIGN KEY (`pet_id`) REFERENCES `Pet` (`pet_id`);

--
-- Constraints for table `Favorites`
--
ALTER TABLE `Favorites`
  ADD CONSTRAINT `favorites_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `Member` (`member_id`),
  ADD CONSTRAINT `favorites_ibfk_2` FOREIGN KEY (`pet_id`) REFERENCES `Pet` (`pet_id`);

--
-- Constraints for table `Pet`
--
ALTER TABLE `Pet`
  ADD CONSTRAINT `pet_ibfk_1` FOREIGN KEY (`shelter_id`) REFERENCES `Shelter` (`shelter_id`);

--
-- Constraints for table `SavedFilterList`
--
ALTER TABLE `SavedFilterList`
  ADD CONSTRAINT `savedfilterlist_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `Member` (`member_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
