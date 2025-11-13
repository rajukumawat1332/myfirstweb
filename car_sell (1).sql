-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 20, 2025 at 12:14 PM
-- Server version: 5.7.36
-- PHP Version: 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `car_sell`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_detail`
--

DROP TABLE IF EXISTS `admin_detail`;
CREATE TABLE IF NOT EXISTS `admin_detail` (
  `admin_id` int(10) NOT NULL,
  `admin_name` varchar(50) NOT NULL,
  `email_id` varchar(50) NOT NULL,
  `pwd` varchar(10) NOT NULL,
  PRIMARY KEY (`admin_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_detail`
--

INSERT INTO `admin_detail` (`admin_id`, `admin_name`, `email_id`, `pwd`) VALUES
(1, 'admin', 'admin@carsell.com', 'admin');

-- --------------------------------------------------------

--
-- Table structure for table `car_category`
--

DROP TABLE IF EXISTS `car_category`;
CREATE TABLE IF NOT EXISTS `car_category` (
  `category_id` int(10) NOT NULL,
  `category` varchar(50) NOT NULL,
  PRIMARY KEY (`category_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `car_category`
--

INSERT INTO `car_category` (`category_id`, `category`) VALUES
(1, 'Suv'),
(2, 'Sedan'),
(3, 'Hatchback');

-- --------------------------------------------------------

--
-- Table structure for table `car_detail`
--

DROP TABLE IF EXISTS `car_detail`;
CREATE TABLE IF NOT EXISTS `car_detail` (
  `car_id` int(10) NOT NULL,
  `car_name` varchar(50) NOT NULL,
  `description` varchar(10000) DEFAULT NULL,
  `category_id` int(10) NOT NULL,
  `price` int(20) NOT NULL,
  `car_image1` varchar(255) DEFAULT NULL,
  `car_image2` varchar(255) DEFAULT NULL,
  `car_image3` varchar(255) DEFAULT NULL,
  `supplier_id` int(10) NOT NULL,
  PRIMARY KEY (`car_id`),
  KEY `category_id` (`category_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `car_detail`
--

INSERT INTO `car_detail` (`car_id`, `car_name`, `description`, `category_id`, `price`, `car_image1`, `car_image2`, `car_image3`, `supplier_id`) VALUES
(1, 'mercedes benz amg g65', 'This is connected to a 7-speed transmission and full-time four wheel drive drivetrain.<br/> The G65 is more oriented towards urban driving, with low-profile tires<br/> and a 0-60 mph (96.56 km/h) time of 5.1 seconds making it fastest of MB G-Class models offered then.', 1, 25500000, 'car_img/1757074783_1.jpeg', 'car_img/1757071341_2.jpeg', 'car_img/1757071341_3.jpeg', 1),
(2, 'Alto', 'The Maruti Suzuki Alto 2025, in its K10 variant, remains a compact, budget-friendly hatchback with updated styling, a 998cc petrol engine, and features like standard dual airbags and ABS with EBD. It offers a 5-speed manual transmission or an optional AMT gearbox, with a claimed mileage of around 24 kmpl, making it ideal for city commuting. ', 3, 400000, 'car_img/1757947133_1.jpeg', 'car_img/1757947133_2.jpeg', 'car_img/1757947133_3.jpeg', 2),
(5, 'Scorpio -N', 'The Scorpio N is a step up from the Scorpio Classic.<br/> Though it remains rugged with a commanding presence,<br/> it is a premium, large, spacious, <br/>and feature-loaded three-row SUV', 1, 2036000, 'car_img/1757945042_1.jpeg', 'car_img/1757945042_2.jpeg', 'car_img/1757945042_3.jpeg', 1),
(3, 'civic type r', 'The Honda Civic Type R is a high-performance, front-wheel-drive hatchback based on the Civic, known for its powerful VTEC turbo engine, stiffened chassis, advanced suspension. It features an immersive, performance-focused interior with red racing seats and an F1-inspired driver display, and comes with a standard 6-speed manual transmission ', 2, 5000000, 'car_img/1756989938.jpeg', 'car_img/1757163012_2.jpeg', 'car_img/1757163012_3.jpeg', 3),
(4, 'BMW M5', 'Engine\r\n4395 cc\r\nPower\r\n717 bhp\r\nTorque\r\n1000 Nm\r\nTransmission\r\nAutomatic\r\nMileage\r\n49.75 kmpl\r\nFuel\r\nPetrol\r\n', 2, 19500000, 'car_img/1757077357_1.jpeg', 'car_img/1757077180_2.jpeg', 'car_img/1757077180_3.jpeg', 3),
(12, 'Maserati Ghibli', 'Fuel Type Hybrid & Petrol Engine 1998 cc, 2979 cc & 3799 cc Power and Torque 330 to 581 bhp & 450 to 730 Nm DriveTrain RWD Acceleration 4.3 to 5.7 seconds Top Speed 254 to 326 kmph', 2, 19900000, 'car_img/1757946907_1.jpeg', 'car_img/1757946907_2.jpeg', 'car_img/1757946907_3.jpeg', 3),
(6, 'Thar Roxx', 'Fuel Type Diesel <br/>Engine 2184 cc <br/>Turbocharged Transmission Manual & Automatic (TC) <br/>Power 150 & 172 bhp <br/>Torque 330 & 370 Nm', 1, 2500000, 'car_img/1757945190_1.jpeg', 'car_img/1757945190_2.jpeg', 'car_img/1757945190_3.jpeg', 1),
(7, 'Range Rover', 'Fuel Type Petrol <br/>Engine 1997 cc <br/>Turbocharged Transmission Automatic (TC)<br/> Power 247 bhp<br/> Torque 365 Nm', 1, 11400000, 'car_img/1757945581_1.jpeg', 'car_img/1757945581_2.jpeg', 'car_img/1757945581_3.jpeg', 1),
(8, 'Toyota Hilux', 'Fuel Type Diesel<br/> Engine 2755 cc <br/>Turbocharged Transmission Manual & Automatic (TC)<br/> Mileage (User Reported) 11 to 12.5 kmpl<br/> Power 201 bhp <br/>Torque 420 & 500 Nm', 1, 3750000, 'car_img/1757946004_1.jpeg', 'car_img/1757946004_2.jpeg', 'car_img/1757946004_3.jpeg', 1),
(9, 'Defender', 'Fuel Type Petrol <br/>Engine 1997 cc<br/> Turbocharged Transmission Automatic (TC)<br/> Power 296 bhp <br/>Torque 400 Nm', 1, 31900000, 'car_img/1757946157_1.jpeg', 'car_img/1757946157_2.jpeg', 'car_img/1757946157_3.jpeg', 1),
(10, 'Rolls-Royce Phantom', 'Fuel Type Petrol<br/> Engine 6749 cc<br/> Power and Torque 563 <br/>bhp & 900 Nm DriveTrain RWD<br/> Acceleration 5.4 seconds<br/> Top Speed 250 kmph', 2, 112000000, 'car_img/1757946434_1.jpeg', 'car_img/1757946434_2.jpeg', 'car_img/1757946434_3.jpeg', 3),
(11, 'Audi A6', 'Fuel Type Petrol <br/>Engine 1984 cc<br/> Power and Torque 261 bhp & 370 Nm<br/> DriveTrain FWD Acceleration 6.7 seconds<br/> Top Speed 250 kmph', 2, 9185000, 'car_img/1757946692_1.jpeg', 'car_img/1757946692_2.jpeg', 'car_img/1757946692_3.jpeg', 3),
(13, 'Porsche Taycan', 'Fuel Type Electric DriveTrain RWD & AWD Acceleration 2.7 to 3.7 seconds Top Speed 230 to 260 kmph', 2, 31300000, 'car_img/1757947041_1.jpeg', 'car_img/1757947041_2.jpeg', 'car_img/1757947041_3.jpeg', 3),
(14, 'Maruti Swift', 'Fuel Type Petrol <br/>Engine 1197 cc<br/> Transmission Manual & Automatic (AMT)<br/> Mileage (ARAI) 24.8 to 25.75 kmpl<br/> Power 80 bhp Torque 111.7 Nm', 3, 1000000, 'car_img/1757947433_1.jpeg', 'car_img/1757947433_2.jpeg', 'car_img/1757947433_3.jpeg', 2),
(15, 'Maruti Wagon R', 'Fuel Type Petrol<br/> Engine 1197 cc<br/> Transmission Manual & Automatic (AMT) Mileage (ARAI) 23.56 to 24.43 kmpl Power 90 bhp Torque 113.7 Nm', 3, 716000, 'car_img/1757947533_1.jpeg', 'car_img/1757947533_2.jpeg', 'car_img/1757947533_3.jpeg', 2),
(16, 'Hyundai i20', 'Fuel Type Petrol Engine 1197 cc Transmission Manual & Automatic (CVT) Mileage (User Reported) 15 to 18 kmpl Power 82 & 87 bhp Torque 114.7 Nm', 3, 1300000, 'car_img/1757947614_1.jpeg', 'car_img/1757947614_2.jpeg', 'car_img/1757947614_3.jpeg', 2),
(17, 'Renault Kwid', 'Fuel Type Petrol Engine 999 cc Transmission Manual & Automatic (AMT) Mileage (ARAI) 21.7 to 22 kmpl Power 67 bhp Torque 91 Nm', 3, 570000, 'car_img/1757947708_1.jpeg', 'car_img/1757947708_2.jpeg', 'car_img/1757947708_3.jpeg', 2),
(18, 'MINI Cooper SE', 'Fuel Type Electric <br/>DriveTrain FWD <br/>Acceleration 7.3 seconds <br/>Top Speed 150 kmph', 3, 5700000, 'car_img/1757947828_1.jpeg', 'car_img/1757947828_2.jpeg', 'car_img/1757947828_3.jpeg', 2);

-- --------------------------------------------------------

--
-- Table structure for table `customer_regis`
--

DROP TABLE IF EXISTS `customer_regis`;
CREATE TABLE IF NOT EXISTS `customer_regis` (
  `cust_regis_id` int(10) NOT NULL,
  `customer_name` varchar(50) NOT NULL,
  `address` varchar(200) NOT NULL,
  `city` varchar(50) NOT NULL,
  `mobile_no` varchar(10) NOT NULL,
  `email_id` varchar(50) NOT NULL,
  `pwd` varchar(10) NOT NULL,
  PRIMARY KEY (`cust_regis_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `customer_regis`
--

INSERT INTO `customer_regis` (`cust_regis_id`, `customer_name`, `address`, `city`, `mobile_no`, `email_id`, `pwd`) VALUES
(1, 'piyush', 'kailash road', 'valsad', '2233445511', 'piyush@yahoo.com', '123456'),
(2, 'dev', 'maninager', 'vapi', '9568576556', 'dev@yahoo.com', '123456');

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

DROP TABLE IF EXISTS `order_detail`;
CREATE TABLE IF NOT EXISTS `order_detail` (
  `order_id` int(10) NOT NULL,
  `order_date` date NOT NULL,
  `cust_regis_id` int(10) NOT NULL,
  `delievery_address` varchar(300) NOT NULL,
  `delievery_mno` varchar(10) NOT NULL,
  `car_id` int(10) NOT NULL,
  `amount` int(10) NOT NULL,
  PRIMARY KEY (`order_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `order_detail`
--

INSERT INTO `order_detail` (`order_id`, `order_date`, `cust_regis_id`, `delievery_address`, `delievery_mno`, `car_id`, `amount`) VALUES
(1, '2025-09-15', 1, 'mograwadi valsad', '9876543210', 1, 25500000),
(2, '2025-09-15', 1, 'kailash road', '1122334455', 4, 19500000),
(3, '2025-09-15', 2, 'dev dershan ', '3445645667', 1, 25500000),
(4, '2025-09-16', 2, 'Valsad Pardi ', '1234567890', 10, 112000000),
(5, '2025-09-16', 1, 'mograwadi', '1122334455', 1, 25500000),
(6, '2025-09-18', 1, 'maninager ', '1234567890', 8, 3750000);

-- --------------------------------------------------------

--
-- Table structure for table `supplier_regis`
--

DROP TABLE IF EXISTS `supplier_regis`;
CREATE TABLE IF NOT EXISTS `supplier_regis` (
  `supplier_id` int(10) NOT NULL,
  `supplier_name` varchar(50) NOT NULL,
  `address` varchar(200) NOT NULL,
  `city` varchar(50) NOT NULL,
  `mobile_no` varchar(10) NOT NULL,
  `email_id` varchar(50) NOT NULL,
  `pwd` varchar(10) NOT NULL,
  PRIMARY KEY (`supplier_id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

--
-- Dumping data for table `supplier_regis`
--

INSERT INTO `supplier_regis` (`supplier_id`, `supplier_name`, `address`, `city`, `mobile_no`, `email_id`, `pwd`) VALUES
(1, 'raj', 'gundlav', 'valsad', '5547567567', 'raj@yahoo.com', '112233'),
(2, 'krishna', 'dharampur', 'valsad', '9586223016', 'krishna@gmail.com', '778899'),
(3, 'Khushi', 'mograwadi laximinagar', 'valsad', '7096345521', 'khushi@yahoo.com', '000000'),
(4, 'raju', 'opp vegetable market', 'valsad', '6969696969', 'raju69@gmail.com', '696969');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
