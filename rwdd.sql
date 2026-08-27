-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Mar 24, 2025 at 08:15 AM
-- Server version: 8.3.0
-- PHP Version: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rwdd`
--

-- --------------------------------------------------------

--
-- Table structure for table `eventparticipants`
--

DROP TABLE IF EXISTS `eventparticipants`;
CREATE TABLE IF NOT EXISTS `eventparticipants` (
  `participant_id` int NOT NULL AUTO_INCREMENT,
  `item_to_bring` varchar(255) NOT NULL,
  `user_id` int NOT NULL,
  `username` varchar(255) NOT NULL,
  PRIMARY KEY (`participant_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `eventparticipants`
--

INSERT INTO `eventparticipants` (`participant_id`, `item_to_bring`, `user_id`, `username`) VALUES
(64, 'broom', 24, '');

-- --------------------------------------------------------

--
-- Table structure for table `item`
--

DROP TABLE IF EXISTS `item`;
CREATE TABLE IF NOT EXISTS `item` (
  `item_id` int NOT NULL AUTO_INCREMENT,
  `item_name` varchar(255) NOT NULL,
  `item_condition` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `user_id` int NOT NULL,
  PRIMARY KEY (`item_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=62 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `item`
--

INSERT INTO `item` (`item_id`, `item_name`, `item_condition`, `description`, `image`, `user_id`) VALUES
(49, 'bamboo toothbrush', 'Brand New', 'meet at Bukit Jalil', 'image/images.jpg', 24),
(50, 'Cotton Kitchen Sponge', 'Lightly Used', ' ', 'image/1720078572140-8a8c5751882d41feafc9db43768fb57e-goods.webp', 7),
(52, ' Cotton Bread Bag', 'Heavily Used', 'condition 6/10', 'image/Untitled1.jpg', 24),
(56, 'Bamboo Soap Dish', 'Lightly Used', ' ', 'image/Bamboo Soap Dish.jpg', 24),
(57, 'Compostable Cotton Buds', 'Brand New', '100 per box', 'image/Compostable Cotton Buds.jpg', 7),
(58, 'Cellulose Kitchen Sponge', 'Heavily Used', 'still useable', 'image/Cellulose Kitchen Sponge.jpg', 24),
(59, ' Kitchen Brush with Coconut Round Head', 'Faulty', 'item is broke', 'image/Kitchen Brush with Coconut Round Head.jpg', 7),
(60, 'Reusable Bamboo Coffee Cup', 'Brand New', 'hi from kajang', 'image/Untitled.jpg', 24),
(61, 'flower pot', 'Brand New', 'new', 'image/flower.jpg', 7);

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
CREATE TABLE IF NOT EXISTS `posts` (
  `id` int NOT NULL AUTO_INCREMENT,
  `topic` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `user_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `topic`, `content`, `image_path`, `user_id`, `created_at`) VALUES
(3, 'Taking More Public Transportation', 'Public transportation plays a crucial role in reducing traffic congestion, lowering carbon emissions, and promoting a more sustainable environment. By choosing to take buses, trains, and other forms of public transit, individuals can help conserve energy, reduce pollution, and contribute to a healthier, more livable community. This post explores the benefits of public transportation and how increasing its usage can positively impact society. 1. Environmental Benefits. One of the most significant advantages of public transportation is its ability to reduce greenhouse gas emissions. Fewer cars on the road mean lower carbon dioxide (CO2) emissions, which helps combat climate change. According to studies, a full bus or train can replace dozens of single-occupancy vehicles, significantly cutting fuel consumption and air pollution. 2. Economic Savings. Public transportation is often more cost-effective than owning and maintaining a private vehicle. The costs associated with fuel, insurance, parking, and vehicle maintenance add up quickly, whereas public transit fares are generally more affordable. In cities with well-developed transit systems, many commuters find it financially advantageous to rely on public transportation instead of dealing with the high costs of driving. Furthermore, increased ridership can lead to better funding for transit infrastructure, improving service efficiency and accessibility for everyone. 3. Reduction of Traffic Congestion. Traffic congestion is a major issue in urban areas, leading to longer commute times, increased fuel consumption, and heightened stress levels for drivers. More people using public transit means fewer cars on the road, easing congestion and making travel more efficient for everyone. When traffic flows smoothly, fuel efficiency improves, and overall transportation-related emissions decrease. Cities that invest in reliable and efficient public transit options help create a more connected and mobile population. 4. Improved Public Health. Fewer vehicles on the road result in reduced air pollution, which can lead to better overall public health. Airborne pollutants from car emissions contribute to respiratory diseases, heart conditions, and other health problems. Cleaner air benefits everyone, especially vulnerable populations such as children, the elderly, and those with preexisting health conditions. Additionally, using public transportation often involves more physical activity, such as walking to and from transit stops. This can contribute to healthier lifestyles and reduce the risk of sedentary-related health issues. 5. Strengthening Community and Social Connectivity. Public transportation encourages social interaction and a sense of community by bringing people together in shared spaces. Unlike the isolation of personal vehicles, public transit fosters connections among diverse groups of people, creating opportunities for networking and engagement. Moreover, well-connected public transit systems improve access to essential services such as healthcare, education, and employment. This accessibility is particularly beneficial for lower-income individuals and those without access to private transportation. Choosing public transportation over private vehicles is a powerful way to contribute to a cleaner, healthier, and more connected community. From reducing environmental impact and saving money to easing traffic congestion and promoting public health, the benefits of public transit extend far beyond the individual. As communities continue to expand and evolve, investing in and utilizing public transportation will play a crucial role in building a more sustainable future. ', '../postforum/uploads/post2.png', 24, '2025-03-21 10:55:13'),
(4, 'Microplastics in Washing Clothes', 'Microplastics are tiny plastic particles, less than five millimeters in size, that pose a significant threat to marine life, ecosystems, and even human health. One of the lesser-known sources of microplastics is washing clothes made from synthetic fabrics like polyester, nylon, and acrylic. Each wash cycle releases thousands of these particles into wastewater, which ultimately finds its way into rivers, oceans, and even our food chain. This forum post explores the impact of microplastics from washing clothes and suggests ways to reduce their release. 1. How Washing Clothes Contributes to Microplastic Pollution Many modern fabrics contain synthetic fibers, which shed tiny plastic particles when washed. These particles are too small for most wastewater treatment plants to filter out, allowing them to enter water bodies. Studies estimate that a single load of laundry can release hundreds of thousands of microplastic fibers into the environment, making textile washing a major contributor to microplastic pollution. 2. Environmental Impact Once microplastics enter water bodies, they pose severe threats to aquatic ecosystems. Marine animals, such as fish and shellfish, mistake these tiny particles for food, leading to ingestion and bioaccumulation. This contamination can disrupt food chains and negatively affect biodiversity. Furthermore, microplastics have been found in drinking water sources, raising concerns about potential health risks for humans. 3. Effects on Human Health Although research on the direct impact of microplastics on human health is ongoing, scientists have detected these particles in drinking water, seafood, and even the air we breathe. Microplastics can absorb harmful chemicals, acting as carriers for pollutants. When ingested, these particles may cause inflammation and other health complications over time. Reducing microplastic pollution is essential to safeguarding both environmental and human well-being. ', '../postforum/uploads/post3.jpg', 24, '2025-03-21 10:55:46'),
(7, 'Energy Conservation Tips', 'Energy conservation is a critical aspect of sustainable living, helping to reduce environmental impact, lower electricity bills, and preserve natural resources. Whether at home, in the workplace, or in our daily routines, small changes can lead to significant energy savings. This forum post explores effective energy conservation tips categorized into various aspects of everyday life. Energy conservation at home can be achieved through various simple yet effective measures. Switching to LED lighting can reduce energy consumption by up to 80% compared to traditional incandescent bulbs while lasting significantly longer. Unplugging electronic devices when not in use prevents them from drawing phantom power, a common but often overlooked source of energy waste. Using energy-efficient appliances with ENERGY STAR ratings ensures lower electricity usage without compromising performance. Optimizing heating and cooling systems by setting thermostats to ideal temperatures, using ceiling fans to circulate air, and cleaning air filters regularly helps maintain energy efficiency. Proper insulation and sealing leaks around windows and doors prevent heat loss, further reducing heating and cooling costs. Additionally, smart power strips that detect and cut off standby power can help prevent unnecessary energy consumption. In the workplace, energy conservation can be promoted by encouraging employees to turn off office equipment at the end of the day. Utilizing natural light by positioning workspaces near windows reduces the need for artificial lighting. Investing in energy-efficient office equipment, such as laptops instead of desktop computers, further minimizes electricity usage. Implementing green commuting plans by encouraging carpooling, biking, or remote work helps decrease fuel consumption and emissions. Regular maintenance of heating, ventilation, and air conditioning (HVAC) systems ensures optimal performance and energy efficiency, ultimately lowering operational costs. Daily activities also offer numerous opportunities to save energy. Washing clothes in cold water reduces the energy required for heating, while line-drying clothes instead of using a dryer conserves electricity. Cooking efficiently by using lids on pots and pans, matching burner sizes to pots, and utilizing energy-efficient appliances like air fryers or microwaves for small meals can significantly cut down on energy use. Limiting hot water consumption through shorter showers and water-efficient showerheads helps conserve both energy and water. Reducing phantom loads by using timers or smart plugs for electronics further minimizes unnecessary power usage. Incorporating renewable energy solutions is another effective way to conserve energy. Installing solar panels reduces dependence on grid electricity and can lead to long-term cost savings. Wind energy, through small wind turbines, provides clean energy for homes and businesses, particularly in rural areas. Geothermal heating and cooling systems use underground heat sources to regulate indoor temperatures efficiently. Additionally, properties near water sources can benefit from micro-hydropower systems to generate renewable energy. Energy conservation is a shared responsibility that benefits both individuals and the environment. By implementing these practical tips, households and workplaces can significantly reduce their energy consumption and carbon footprint. ', '../postforum/uploads/post1.jpg', 7, '2025-03-21 13:38:11');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

DROP TABLE IF EXISTS `user`;
CREATE TABLE IF NOT EXISTS `user` (
  `user_id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`user_id`, `username`, `password`, `email`, `gender`) VALUES
(7, 'shanice', '1234', 'shanice@gmail.com', 'Female'),
(8, 'admin', 'admin1234', 'ecommunityadmin@gmail.com', 'Male'),
(24, 'weixuan', '1234', 'weixuan04@gmail.com', 'Male');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `eventparticipants`
--
ALTER TABLE `eventparticipants`
  ADD CONSTRAINT `eventparticipants_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `item`
--
ALTER TABLE `item`
  ADD CONSTRAINT `item_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
