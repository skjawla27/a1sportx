-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 28, 2026 at 11:09 PM
-- Server version: 10.6.24-MariaDB-cll-lve
-- PHP Version: 8.3.29

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `a1sportx`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `Id` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `CDate` datetime NOT NULL,
  `UDate` datetime NOT NULL,
  `IsDelete` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`Id`, `title`, `description`, `CDate`, `UDate`, `IsDelete`) VALUES
(1, 'We Are Providing Premium Sports Gear for Every Champion', 'Introducing Sportsx â€” where innovation meets performance! We craft cutting-edge sports gear designed for athletes who strive for greatness. Every product is engineered with precision, combining advanced technology and premium materials to boost your game. From training essentials to professional equipment, Sportsx empowers you to push limits and achieve peak performance. Gear up, stand out, and conquer every challenge with confidence. Your journey to excellence starts with Sportsx. <br/>\r\nDiscover high-quality sports products designed to boost your performance. We are providing top-tier equipment for athletes of all levels â€” from training essentials to professional gear. Step up your game with innovation, comfort, and durability. Your journey to greatness starts with the right sports gear!', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0);

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `Id` tinyint(4) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `CDate` datetime NOT NULL,
  `UDate` datetime NOT NULL,
  `IsDelete` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`Id`, `title`, `description`, `image`, `CDate`, `UDate`, `IsDelete`) VALUES
(1, 'Complete Cricket Kit for Ultimate Performance and Comfort', 'A high-quality cricket kit ensures top performance on the field. It includes essential gear like a bat, gloves, pads, and balls, providing comfort and protection. Invest in a durable kit to enhance your game.', '1743153769_1.png', '2025-03-28 14:15:35', '2025-03-28 14:52:49', 0),
(2, 'Premium Batting Gloves for Grip, Protection, and Comfort', 'Batting gloves improve grip and protect hands from fast deliveries. High-quality gloves provide ventilation, flexibility, and superior padding. Choose gloves with sweat-resistant material for better performance and a comfortable playing experience.', '1743153801_2.png', '2025-03-28 14:53:21', '2025-03-28 14:53:21', 0),
(3, 'Best Wicket-Keeping Gloves for Superior Ball Control', 'Wicket-keeping gloves are essential for catching and controlling the ball. They offer reinforced padding, a snug fit, and excellent grip. Invest in durable gloves to enhance performance and ensure protection while keeping wickets.', '1743153864_3.png', '2025-03-28 14:54:24', '2025-03-28 14:54:24', 0),
(4, 'Durable Wicket-Keeping Pads for Safety and Performance', 'Keeping pads safeguard the legs from powerful deliveries and accidental hits. They offer superior shock absorption and comfort. Lightweight, flexible, and well-padded pads improve mobility and enhance a wicketkeeperâ€™s confidence on the field.', '1743153921_4.png', '2025-03-28 14:55:21', '2025-03-28 14:55:21', 0),
(5, 'Cricket Red Ball for Test Matches and Practice', 'The red cricket ball is ideal for test matches and long-format games. Made with premium leather, it offers durability, balance, and great seam movement. A well-stitched red ball enhances swing and spin capabilities.', '1743153961_5.png', '2025-03-28 14:56:01', '2025-03-28 14:56:01', 0),
(6, 'Spacious Kit Bag for Easy Equipment Storage', 'A high-quality kit bag ensures safe and organized storage of cricket gear. It features multiple compartments, durable zippers, and comfortable straps. A well-structured bag helps players carry their equipment conveniently and securely.', '1743153996_8.png', '2025-03-28 14:56:36', '2025-03-28 14:56:36', 0);

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `Id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `address` varchar(100) NOT NULL,
  `message` text NOT NULL,
  `CDate` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`Id`, `name`, `email`, `address`, `message`, `CDate`) VALUES
(1, 'sam', 'demo@gmail.com', 'Meerut', 'this message is for testing purpose.', '2025-03-28 13:48:54'),
(2, 'Ankit S', 'letsgetuoptimize@gmail.com', 'Avenue Des Sartiaux 252', 'Hey team a1sportx.com,\r\n\r\nI would like to discuss SEO!\r\n\r\nI can help your website to get on first page of Google and increase the number of leads and sales you are getting from your website.\r\n\r\nMay I send you a quote & price list?\r\n\r\nBests Regards,\r\nAnkit\r\nBest AI SEO Company\r\nAccounts Manager\r\nwww.bestaiseocompany.com\r\nPhone No: +1Â (949)Â 508-0277', '2025-04-07 10:53:50'),
(3, 'Amelia Brown', 'ameliabrown5812@gmail.com', '64 South Street', 'Hi there,\r\n\r\nWe run a Youtube growth service, where we can increase your subscriber count safely and practically. \r\n\r\n- Guaranteed: We guarantee to gain you 700-1500 new subscribers each month.\r\n- Real, human subscribers who subscribe because they are interested in your channel/videos.\r\n- Safe: All actions are done, without using any automated tasks / bots.\r\n\r\nOur price is just $60 (USD) per month and we can start immediately.\r\n\r\nIf you are interested then we can discuss further.\r\n\r\nKind Regards,\r\nAmelia', '2025-04-07 15:41:34'),
(4, 'Mike Jacques Willems', 'info@digital-x-press.com', 'https://www.digital-x-press.com/unbeatable-seo/', 'Greetings, \r\n \r\nI realize that many find it challenging understanding that SEO requires time and a strategic ongoing investment. \r\n \r\nSadly, very few site owners have the patience to witness the progressive yet business-changing results that can completely change their online presence. \r\n \r\nWith Googleâ€™s evolving algorithms, a reliable, commitment to SEO is essential for securing a sustainable profit. \r\n \r\nIf you believe this as the right strategy, work with us! \r\n \r\nDiscover Our Custom SEO Plans \r\nhttps://www.digital-x-press.com/unbeatable-seo/ \r\n \r\nContact Us on Live Support \r\nhttps://www.digital-x-press.com/whatsapp-us/ \r\n \r\nWe provide exceptional value for your marketing budget, and you will be glad choosing us as your SEO partner. \r\n \r\nBest regards, \r\nDigital X SEO Experts \r\nPhone/WhatsApp: +1 (844) 754-1148', '2025-04-08 15:15:23'),
(5, 'Joanna Riggs', 'joannariggs012@gmail.com', '49 Beckenham Rd', 'Hi,\r\n\r\nI just visited a1sportx.com and wondered if you&#39;d ever thought about having an engaging video to explain what you do?\r\n\r\nOur videos cost just $195 for a 30 second video ($239 for 60 seconds) and include a full script, voice-over and video.\r\n\r\nI can show you some previous videos we&#39;ve done if you want me to send some over. Let me know if you&#39;re interested in seeing samples of our previous work.\r\n\r\nRegards,\r\nJoanna\r\n\r\nUnsubscribe: https://removeme.live/unsubscribe.php?d=a1sportx.com', '2025-04-09 23:02:24'),
(6, 'Ankit S', 'letsgetuoptimize@gmail.com', '', 'Hey team a1sportx.com,\r\n\r\nI would like to discuss SEO!\r\n\r\nI can help your website to get on first page of Google and increase the number of leads and sales you are getting from your website.\r\n\r\nMay I send you a quote & price list?\r\n\r\nBests Regards,\r\nAnkit\r\nBest AI SEO Company\r\nAccounts Manager\r\nwww.bestaiseocompany.com\r\nPhone No: +1Â (949)Â 508-0277', '2025-04-11 19:49:08'),
(7, 'Mike Tim Robertson', 'mike@monkeydigital.co', 'https://www.monkeydigital.co/join-our-affiliate-program/', 'Hello, \r\n \r\nThis is Mike from Monkey Digital, \r\nI am reaching out to discuss a exciting collaboration. \r\n \r\nHow would you like to show our ads on your platform and redirect via your unique tracking link towards high-demand SEO solutions from our business? \r\n \r\nThis way, you make a recurring 35% profit share, month after month from any transactions that generate from your site. \r\n \r\nThink about it, most website owners need SEO, so this is a huge opportunity. \r\n \r\nWe already have thousands of affiliates and our payments are paid out on time. \r\nLast month, we reached $27280 in commissions to our partners. \r\n \r\nIf this sounds good, kindly message us here: \r\nhttps://monkeydigital.co/affiliates-whatsapp/ \r\n \r\nOr register today: \r\nhttps://www.monkeydigital.co/join-our-affiliate-program/ \r\n \r\nCheers, \r\nMike Tim Robertson\r\n \r\nPhone/whatsapp: +1 (775) 314-7914', '2025-04-14 18:55:54'),
(8, 'Ankit S', 'info@bestaiseocompany.com', 'Hauptstrasse 46', 'Hey team a1sportx.com,\r\n\r\nI would like to discuss SEO!\r\n\r\nI can help your website to get on first page of Google and increase the number of leads and sales you are getting from your website.\r\n\r\nMay I send you a quote & price list?\r\n\r\nBests Regards,\r\nAnkit\r\nBest AI SEO Company\r\nAccounts Manager\r\nwww.bestaiseocompany.com\r\nPhone No: +1Â (949)Â 508-0277', '2025-04-22 11:15:53'),
(9, 'Ankit S', 'bestaiseocompany@gmail.com', 'Dirck Van Swietenlaan 122', 'Hey team a1sportx.com,\r\n\r\nI would like to discuss SEO!\r\n\r\nI can help your website to get on first page of Google and increase the number of leads and sales you are getting from your website.\r\n\r\nMay I send you a quote & price list?\r\n\r\nBests Regards,\r\nAnkit\r\nBest AI SEO Company\r\nAccounts Manager\r\nwww.bestaiseocompany.com\r\nPhone No: +1Â (949)Â 508-0277', '2025-04-25 19:21:41'),
(10, 'Ulrike Cathcart', 'cathcart.ulrike46@gmail.com', '29 Rue De La Republique', 'Hi,\r\n\r\nKudos on your new domain a1sportx.com! It&#39;s thrilling to embark on a new online adventure.\r\n\r\nFollowing our program to support new domain owners, I&#39;m connecting with a valuable resource for a1sportx.com.\r\n\r\nIt&#39;s called the Google Maps Lead Collector - a Chrome extension that helps you locate local businesses in your area. \r\n\r\nI&#39;ve created a quick video that illustrates how it works:\r\nhttps://www.youtube.com/watch?time_continue=20&v=1Dd7i4vNgu0\r\n\r\nThis complimentary tool enables you to:\r\n\r\nInstantly obtain targeted business leads\r\nLocate potential clients in targeted industries\r\nStreamline your outreach\r\nStart growing your business right away\r\nYou&#39;ll get 50 leads per search with unlimited the number of searches!\r\nSimply grab your free copy from the video description.\r\n\r\nhttps://www.youtube.com/watch?time_continue=20&v=1Dd7i4vNgu0\r\n\r\nWishing you success with a1sportx.com! If you need any help kicking off a1sportx.com, feel free to reach out.\r\n\r\nAll the best, \r\nUlrike Cathcart \r\nOnline Marketing Expert', '2025-04-27 16:41:11'),
(11, 'Ankit S', 'info@bestaiseocompany.com', '3908 Plainfield Avenue', 'Hey team a1sportx.com,\r\n\r\nHope your doing well!\r\n\r\nI just following your website and realized that despite having a good design; but it was not ranking high on any of the Search Engines (Google, Yahoo & Bing) for most of the keywords related to your business.\r\n\r\nWe can place your website on Google&#39;s 1st page.\r\n\r\n*  Top ranking on Google search!\r\n*  Improve website clicks and views!\r\n*  Increase Your Leads, clients & Revenue!\r\n\r\nInterested? Please provide your name, contact information, and email.\r\n\r\nBests Regards,\r\nAnkit\r\nBest AI SEO Company\r\nAccounts Manager\r\nwww.bestaiseocompany.com\r\nPhone No: +1Â (949)Â 508-0277', '2025-05-04 16:08:02'),
(12, 'Anna Wilson', 'annawilson.web@gmail.com', 'Los-Angeles-Platz 91', 'Boost www.a1sportx.com with &#39;Money Robot AI&#39; â€“ an advanced automated link building software, now available with a 7-day free trial!\r\n\r\n\r\n\r\ní ½í±‰ Sign up today: http://moneyrobot.marketinghelp.online/\r\n\r\n\r\n\r\nâœ… No credit card required\r\n\r\nâœ… Easy to use\r\n\r\nâœ… Fully automated SEO solution\r\n\r\n\r\nNote: Kindly ignore if found irrelevant', '2025-05-06 19:58:50'),
(13, 'Ankit S', 'letsgetuoptimize@gmail.com', '', 'Hey team a1sportx.com,\r\n\r\nI would like to discuss SEO!\r\n\r\nI can help your website to get on first page of Google and increase the number of leads and sales you are getting from your website.\r\n\r\nMay I send you a quote & price list?\r\n\r\nBests Regards,\r\nAnkit\r\nBest AI SEO Company\r\nAccounts Manager\r\nwww.letsgetoptimize.com\r\nPhone No: +1Â (949)Â 508-0277', '2025-05-07 22:40:57'),
(14, 'Ishaan Developer', 'ishaandeveloper.web@gmail.com', 'Meinekestra?E 40', 'For your website - http://www.a1sportx.com/\r\n\r\nGet a free website scan, daily insights, and a personalized growth planâ€”trusted by 500,000+ businesses.\r\n\r\nFree Website Scan. Smarter Growth - Sign Up now - diib.seogrowth.site/\r\n\r\nâ€”All in one place?\r\nâ€”No tech skills needed.\r\n\r\nSee whatâ€™s holding your site - a1sportx.com - back and how to fix itâ€”fast.	\r\n\r\nHave a wonderful day!', '2025-05-10 23:47:05'),
(15, 'Ankit S', 'info@bestaiseocompany.com', 'Ul. Bobrow 37', 'Hey team a1sportx.com,\r\n\r\nHope your doing well!\r\n\r\nI just following your website and realized that despite having a good design; but it was not ranking high on any of the Search Engines (Google, Yahoo & Bing) for most of the keywords related to your business.\r\n\r\nWe can place your website on Google&#39;s 1st page.\r\n\r\n*  Top ranking on Google search!\r\n*  Improve website clicks and views!\r\n*  Increase Your Leads, clients & Revenue!\r\n\r\nInterested? Please provide your name, contact information, and email.\r\n\r\nBests Regards,\r\nAnkit\r\nBest AI SEO Company\r\nAccounts Manager\r\nwww.bestaiseocompany.com\r\nPhone No: +1Â (949)Â 508-0277', '2025-05-13 19:10:55'),
(16, 'Ankit S', 'info@bestaiseocompany.com', 'Machelsesteenweg 191', 'Hey team a1sportx.com,\r\n\r\nI would like to discuss SEO!\r\n\r\nI can help your website to get on first page of Google and increase the number of leads and sales you are getting from your website.\r\n\r\nMay I send you a quote & price list?\r\n\r\nBests Regards,\r\nAnkit\r\nBest AI SEO Company\r\nAccounts Manager\r\nwww.bestaiseocompany.com\r\nPhone No: +1Â (949)Â 508-0277', '2025-05-18 10:15:00'),
(17, 'Mike Jean Evans', 'mike@monkeydigital.co', 'https://www.monkeydigital.co/product/country-targeted-traffic/', 'Hi there, \r\n \r\nI wanted to reach out with something that could seriously help your websiteâ€™s traffic. We work with a trusted ad network that allows us to deliver real, geo-targeted social ads traffic for just $10 per 10,000 visits. \r\n \r\nThis isn&#39;t fake trafficâ€”itâ€™s actual users, tailored to your preferred location and niche. \r\n \r\nWhat you get: \r\n \r\n10,000+ high-quality visitors for just $10 \r\nCountry-specific traffic for your chosen location \r\nScalability available based on your needs \r\nTrusted by SEO expertsâ€”we even use this for our SEO clients! \r\n \r\nInterested? Check out the details here: \r\nhttps://www.monkeydigital.co/product/country-targeted-traffic/ \r\n \r\nOr chat with us on WhatsApp: \r\nhttps://monkeydigital.co/whatsapp-us/ \r\n \r\nLooking forward to working with you! \r\n \r\nBest, \r\nMike Jean Evans\r\n \r\nPhone/whatsapp: +1 (775) 314-7914', '2025-05-19 17:12:12'),
(18, 'lkjdretlvssss www.yandex.ru', 'john@protdskeit.ru', 'lkjdretlvssss www.yandex.ru', 'lkjdretlvssss www.yandex.ru', '2025-05-20 10:52:43'),
(19, 'Elouise Southerland', 'elouise.southerland@gmail.com', 'Brogade 80', 'Access ChatGPT, Claude, Gemini Pro , Kling AI, LLaMA, Mistral, DALL.E, LLaMa & moreâ€”all from a single dashboard.\r\n\r\nNo subscriptions or no monthly feesâ€”pay once and enjoy lifetime access.\r\n\r\nAutomatically switch between AI models based on task requirements.\r\n\r\nAnd much more ... hamsterkombat.expert/AIIntelliKit', '2025-05-26 20:08:01'),
(20, 'Wendi Rotton', 'wendi.rotton@gmail.com', 'Tradgardsgatan 79', 'Hi [a1sportx.com],\r\n\r\nI came across this guide thatâ€™s helping local and small businesses grow their online presence without spending money.\r\n\r\nStart your free trial now -  http://socialboosthub.click/\r\n\r\nLearn more - https://boost-social-hub.blogspot.com/2025/05/free-social-media-advertising.html\r\n\r\nItâ€™s beginner-friendly and perfect if youâ€™re looking to grow without a big budget.\r\n\r\nHope it helps!\r\n[Social Boost Hub]', '2025-06-08 06:07:17'),
(21, 'Floyd Guerra', 'floyd.guerra@gmail.com', 'Avenida Aurora Ariza Meloni 2000', 'Dear team,\r\n\r\nTo helps business owners get more done by matching them with top-tier virtual assistants.\r\n\r\nThe #1 VA provider globally offering cutting-edge solutions..\r\n\r\nPerfect for handling:\r\n\r\nâœ”ï¸ 24-hour onboarding\r\nâœ”ï¸ Top 0.1% of applicants hired\r\nâœ”ï¸ No long-term contracts\r\nâœ”ï¸ Onboard in 24 hours\r\nâœ”ï¸ Trained in 50+ tools\r\nâœ”ï¸ Cancel anytime\r\n\r\nGrow lean and fast with virtual support.\r\n\r\ní ½í±‰ Explore More : https://rb.gy/t9ir76\r\n\r\nThank you\r\nMarketing Help Online\r\n\r\n\r\nNote: Kindly ignore if found irrelevant', '2025-06-09 19:12:12'),
(22, 'Kelly Neighbour', 'kelly.neighbour26@hotmail.com', 'Buelowstrasse 64', 'Hey [a1sportx.com],\r\n\r\nWhat if SEO didnâ€™t have to be a grind?\r\n\r\nWith Magic Submitter, you can:\r\n\r\nâ€” Submits to 2,000+ sites\r\nâ€” Builds backlinks fast\r\nâ€” Spins content to keep Google happy\r\nâ€” No manual work, just results\r\n\r\ní ½í²¥ Try it for just $4.95 and see the difference:\r\n\r\ní ½í±‰ Start Your Trial Now - https://urlr.me/atguDX\r\n\r\nRead blog - https://shorturl.asia/onufU\r\n\r\nâ€” [Marketing Help] â€”\r\n\r\nThank you\r\nMarketing Help Online\r\n\r\n\r\nNote: Kindly ignore if found irrelevant', '2025-06-14 15:28:42'),
(23, 'Bemi Brooks', 'bemibrooks.dev@gmail.com', 'Rua Tiete 932', 'Dear team,\r\n\r\nI hope you&#39;re doing well.\r\n\r\nI came across your site &#34; a1sportx.com &#34;! discovered your website through our domain monitoring tool. With this milestone reached, itâ€™s the perfect stage to enhance your visibility online. \r\n\r\nNot sure how to boost your websiteâ€™s performance? Let us show you the way forward.\r\n\r\n    âœ… SEO â€“ Comprehensive SEO strategies tailored for measurable success\r\n\r\n    âœ… Social Media Marketingâ€“ Facebook, LinkedIn, Instagram, YouTube etc.\r\n\r\n    âœ… Web Design â€“ Sleek, responsive websites and complete redesign solutions\r\n\r\n    âœ… Google Ads â€“ Sharply-targeted PPC campaigns engineered to boost returns\r\n\r\nInterested? Just reply with your name, phone, and email.\r\n\r\nCheers,\r\nBemi Brooks | Sr. SEO & Local Listings Expert\r\nMapMyBiz.org\r\n\r\nâ€œI believe your work deserves to be found.â€\r\n\r\n\r\n\r\n\r\n\r\n                        Note: - If youâ€™re not Interested in our Services, send us  &#34; NO &#34;', '2025-06-14 17:58:34'),
(24, 'Loren Hammack', 'hammack.loren@gmail.com', 'Holzstrasse 33', 'Hey [a1sportx.com],\r\n\r\nWhat if SEO didnâ€™t have to be a grind?\r\n\r\nWith Magic Submitter, you can:\r\n\r\nâ€” Submits to 2,000+ sites\r\nâ€” Builds backlinks fast\r\nâ€” Spins content to keep Google happy\r\nâ€” No manual work, just results\r\n\r\ní ½í²¥ Try it for just $4.95 and see the difference:\r\n\r\ní ½í±‰ Start Your Trial Now - https://urlr.me/atguDX\r\n\r\nRead blog - https://shorturl.asia/onufU\r\n\r\nâ€” [Marketing Help] â€”\r\n\r\nThank you\r\nMarketing Help Online\r\n\r\n\r\nNote: Kindly ignore if found irrelevant', '2025-06-15 22:30:12'),
(25, 'Allison Prince', 'allison.prince@gmail.com', '98 Rue Des Six Freres Ruellan', '30-Second Trick Turns My Phone Into a $500/Day Cash Machineâ€\r\nJust Tap The &#34;Secret Button&#34; To Cash In From This $385 Billion WiFi Profit Loophole!\r\n\r\nAnd much more ... https://www.novaai.expert/PassiveIncome', '2025-06-27 22:20:30'),
(26, 'Cristina Burd', 'burd.cristina@yahoo.com', 'Maalderijplein 69', 'Still subscribing to five different AI platforms?\r\n\r\nIt ends here.\r\n\r\nIntroducing a disruptive AI hub that gives you instant access to the entire AI universe â€” with no API fees, no monthly charges, no hidden costs.\r\n\r\nUse MidJourney from one clean dashboard.\r\nNo dev skills. No setup. No waiting.\r\n\r\nAutomate workflows with ease.\r\nEverything you need. Nothing you donâ€™t.\r\n\r\nWhy pay when you can grab it all for a one-time cost?\r\n\r\nGrab your access now  https://asnetwork.site/9816372', '2025-07-01 07:45:47'),
(27, 'Brandon Hetrick', 'brandon.hetrick@gmail.com', 'Rue Du Centre 321', '- With 1-Click Generate â€œVirtual Humanâ€ Videos \r\n- All Of Our Views Turns Into Huge Paydays ($500+)\r\n- Our Videos Dominate ANY Platform No Matter Which (TikTok, IG, FB, YT,...) \r\n... more https://www.novaai.expert/Humanify\r\n- Generate Videos In Over 50 Languages And Dozens Of Accentsâ€¦ \r\n- No Recording Or Editing Required Whatsoever  \r\n- ZERO Manual Work With Humanify. Never Write Scripts, And Never Record \r\n- We Get Over 100,000 Views Daily On Our Videosâ€¦ \r\n- Works In Any Niche No Matter What\r\n- No Complicated Setup - Get Up And Running In 2 Minutes\r\n- Our Clients Generate Hundreds Of Dollars Working Less Than 2 Min\r\n- ZERO Upfront Cost - Get Up And Running Immediately\r\n- 30 Days Money-Back Guarantee\r\n... more https://www.novaai.expert/Humanify', '2025-07-09 04:43:24'),
(28, 'Ezekiel Hasan', 'ezekiel.hasan@yahoo.com', 'Vasterviksgatan 27', 'UNSEEN Worldâ€™s 1st-Ever Smartest AI Let Us Easily\r\nAutomate, Rank & Monetize FACELESS\r\nYouTube Videos In High-CPM Niches In 5 Min & See Results Without Any Tech Skills, Subs Or Budget!\r\n\r\nHow We Use High-CPM Automation To Bypass Algorithms, Crush Shadowbans, And Unlock Traffic, Rankings, and Commissions Even On Brand-New Channels!\r\n\r\nmore ... https://www.novaai.expert/VidFortuneAI', '2025-07-19 02:49:07'),
(29, 'Bettye Farias', 'bettye.farias42@gmail.com', 'Via Piccinni 149', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nBrand New Ai App That Let&#39;s YOU Launch\r\nProfitable Faceless YouTube Channels\r\nWith 100% Done-For-You : \r\n\r\n- Thumbnails & More\r\n- Viral & Engaging Videos\r\n- Scroll-Stopping Shorts\r\n- Human-Like Avatars\r\n- AI Ideas & Scripts\r\n- Thumbnails & More\r\n\r\nWithout Showing Your Face â€” Even If Youâ€™re NOT MrBeast!\r\nAuto-Post, Auto-Rank & Auto-Reply on YouTubeâ€”Attract\r\nMillions of Views & Subscribers on Autopilot.\r\nNo Face on Camera | No Recording | No Editing Skills Needed\r\n\r\nSee it in action: https://goldsolutions.pro/AITubeStar\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-07-21 08:22:32'),
(30, 'Marian Beaufort', 'marian.beaufort@gmail.com', 'Ul. Burzliwa 109', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nâ€œ60-Second Trick Turns My Phone Into\r\na $100/Day EMAIL Cash Machineâ€\r\n 5 MINUTES PER DAY - NO Experience Required | NO HARD WORK | INSTANT PAYMENTS \r\n \r\n The Best Part is,\r\nI Donâ€™t Have To Create Anythingâ€¦\r\nYup, I donâ€™t have to create my own digital or physical products.\r\n\r\nSee it in action: https://goldsolutions.pro/EmailCashMachine\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-07-25 00:46:17'),
(31, 'Collette Patch', 'patch.collette@gmail.com', 'Holstenwall 25', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\n\r\nGrab the Authentic and HD-QUALITY &#34;Baking Video&#34; Library with Re-Sell Rights!\r\nIntroducing... &#34;BakeFlix&#34;\r\nYour Ultimate Baking Video Collection to Master the Art of Baking and Build Profitable Social Media Channel!\r\n\r\nBrand New - Engaging Videos in High Demand Niche Everyone will LOVE!\r\nCovering the most trending business niches to reach the wider audience\r\nSave your Time, Effort and Money on Hiring &#39;Un-Skillful&#39; Content Creator\r\nAll Done for You and Ready To Upload on Various Social Media to Get Viral Traffic\r\nClaim The Commercial & Re-Sell Rights To A Proven To Sell Package\r\nUse it to Generate maximum profits with minimum input of time and money\r\n\r\nSee it in action: https://goldsolutions.pro/BAKEFLIX\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-03 04:15:15'),
(32, 'Tiara Coldiron', 'coldiron.tiara@outlook.com', '3252 Nelson Street', 'Hi,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nFirst To Market AI App That Creates Mind Blowing\r\n\r\nNo API Key Cost    |    No Designing Skills     |    No Monthly Fees Required\r\n\r\nOnly 3 EASY Clicks- Instantly Create & Sell Jaw-Dropping AI Images, AI Videos, Graphics, Visuals, Arts Etc To Hordes Of Hungry Audience for Top Dollar \r\n\r\nAll From One Single Dashboard, For A Low One-Time Fee\r\n\r\n\r\nLearn more: https://www.youtube.com/watch?v=8_3AOJj8lTg\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://topcasworld.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Jordan Matthews', '2025-08-06 01:03:28'),
(33, 'Dora Jung', 'dora.jung33@gmail.com', '11 Rockhampton Qld', 'Hi,\r\n\r\nFinally, Access (ChatGPT,DeepSeek, Runaway ML, Leonardo AI, DALL-E, Pika Labs, Canva AI, Claude 3, Gemini, Copilot, Hugging Face, ElevenLab, Llama, MidJourney, AgentGPT, Jasper, Stable Diffusion, Synthesia, Perplexity AI, Open AI Whisper, and 350+ more) Without Paying Their Hefty Fees\r\n\r\nImagine Creating Website With Claude AI, Write Itâ€™s Content With ChatGPT/DeepSeek, Create Its Logo & 3D Boxshot With Leonardo AI, Create Itâ€™s Landing Page With Canva AI & Promote It With Copilot \r\n\r\nLearn more: https://www.youtube.com/watch?v=GY1x2NWs9EA\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://topcasworld.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Jordan Matthews', '2025-08-07 02:53:35'),
(34, 'Amelia Pepper', 'pepper.amelia@gmail.com', 'Vila Sotero 664', 'We have a promotional offer for your website a1sportx.com.\r\nIn 30 Seconds Or Lessâ€¦\r\nSending Us A Surge Of 1,478 Clicks A Day 100% FREE\r\n(Sneak Any URL You Want, Even Affiliate Links, We Send Traffic To Affiliate Links Directly, And Make $285.78 A Day Doing That )\r\n(You Donâ€™t Need A Website, Hosting, A Domain, Or Even To Write A Single wordâ€¦)\r\nNo Technical Skills - No Experience - No Coding - No Setup - No Waiting\r\nWatch How We Generate 342 Clicks Per Hour In 27 Seconds Flatâ€¦\r\n\r\nSee it in action: https://www.novaai.expert/SneakAI\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://www.novaai.expert/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-07 23:58:38'),
(35, 'Mavis Medlock', 'medlock.mavis@gmail.com', 'Haid 64', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nCREATE 100s of STUDIO QUALITY SCROLL-STOPPING SHORT VIDEO â€” From a Keyword, Auto-Prompt or Image\r\nHOOK VIEWERS IN SECONDS â€” With Visually Stunning, Cinematic Shorts\r\nBUILD A VIRAL BRAND â€” Gain Followers, Fame & Passive Income.\r\nBECOME A SHORTS CREATOR POWERHOUSE â€” No Camera, No Talking, No Editing Needed\r\n100% YouTube Monetization Friendly â€“ Easily Customize Script, Voice or Branding to Avoid â€œAI-Onlyâ€ Restrictions\r\nPOST & GO VIRAL ON YouTube, TikTok, Instagram, Facebook & More â€” In 1 Click\r\n\r\nSee it in action: https://www.novaai.expert/ShortBeastAI\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://www.novaai.expert/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-10 17:09:07'),
(36, 'Jennie Jersey', 'jersey.jennie60@msn.com', 'Hallesches Ufer 14', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\n DAILY TRAFFIC TO ANY URL FROM 10 X HIGH PERFORMING TRAFFIC SOURCES\r\nNO EXPERIENCE, EMAIL LIST OR TECH SKILLS REQUIRED\r\n\r\nSee it in action: https://goldsolutions.pro/TrafficManiac\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-11 02:32:59'),
(37, 'Kathie Carslaw', 'kathie.carslaw@gmail.com', 'Industrigata 98', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nâ€œThe Underground Method That Creates Invisible Pages Google Canâ€™t Resistâ€¦ And Sends You Free Traffic on Demandâ€\r\nBrand New & Never Seen Before â€“ Turn secret Ghost Pages into trafficâ€‘pumping machines without anyone knowing what youâ€™re doing.\r\nNo Website Needed â€“ Ghost Pages become your siteâ€¦ instantly.\r\nZero Tech Skills Required â€“ If you can click a mouse, you can do this.\r\nWorks Anywhere â€“ Run this from anywhere in the world.\r\nPerfect for Beginners & Pros â€“ Affiliate marketers, small biz owners, coachesâ€¦ anyone who wants free buyer traffic fast.\r\nStay Totally Anonymous â€“ Competitors canâ€™t figure out your source, but theyâ€™ll see you everywhere.\r\nFast Setup â€“ Be live and ready in under 30 minutes\r\n\r\nSee it in action: https://goldsolutions.pro/GhostPages\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-12 06:49:18'),
(38, 'Roy Daily', 'daily.roy@gmail.com', 'Travessa Nissei 395', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nâ€œ30-Second Trick Turns My Phone Into\r\na $1,000/Day WiFI CASH BOTâ€\r\nJust Tap The &#34;Secret Button&#34; To Cash In From This $385 Billion A.I WiFi Cash Loophole!\r\n\r\nSee it in action: https://goldsolutions.pro/WiFiCashBot\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-12 14:47:11'),
(39, 'Jody Sirmans', 'jody.sirmans@gmail.com', 'Piazza Rezzonico 86', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nCreate with Purpose\r\ní ¼í¾¯ Feeling stuck, overwhelmed, or unsure where to start?\r\nThis video breaks it all down. Step-by-step. No fluff. No hype. Watch it now. It might just be the turning point youâ€™ve been waiting for. Watch now before itâ€™s too late. \r\n\r\nWatch this video before it&#39;s gone. \r\n\r\nSee it in action: https://goldsolutions.pro/MonetizeYourFuture\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-13 16:21:31'),
(40, 'Ethel Padilla', 'ethel.padilla@gmail.com', '90 Round Drive', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nAI has made it easier than ever to build a reliable business, powered by an email list that grows itselfâ€¦and be managed in under 30 minutes per day.\r\nThis isnâ€™t theory. Itâ€™s not hype.\r\nItâ€™s the exact system we used to generate $94,113 in just 11 weeks ... while building it live, from scratch, in front of a small test group.\r\n\r\nSee it in action: https://www.novaai.expert/AIScaleStack\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://www.novaai.expert/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-15 12:33:37'),
(41, 'Monika Melancon', 'monika.melancon@gmail.com', 'Via Archimede 82', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nWorldâ€™s First AI App That Rank Any Link We Want #1 In Google For Any Keyword We Want... In 30 Seconds Or Lessâ€¦\r\nSending Us A Surge Of 1,478 Clicks A Day 100% FREE\r\nNo Technical Skills - No Experience - No Coding - No Setup - No Waiting\r\nWatch How We Generate 342 Clicks Per Hour In 27 Seconds Flatâ€¦\r\n\r\nSee it in action: https://goldsolutions.pro/SneakAI\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-16 21:29:16'),
(42, 'Tiara Worthington', 'worthington.tiara@gmail.com', '82 Bayfield Street', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nDo you want to build a profitable online business without spending countless hours and thousands of dollars creating content from scratch?\r\nAre you looking for a done-for-you product that you can sell as your own and keep ALL of the profits for yourself?\r\nAre you looking for high-quality content that you can take and turn into anything you want? A lead magnet, articles for your blog, social media content, etc?\r\nOr even sell private label rights to the entire thing as if youâ€™d created it yourself?\r\nIf you answered â€œYES!â€ to any of these questions, the Essential Copywriting Toolkit PLR Package is the shortcut youâ€™ve been looking for!\r\n\r\nSee it in action: https://goldsolutions.pro/EssentialCopywritingToolkit\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-17 08:35:20'),
(43, 'Candice Edmonds', 'candice.edmonds@gmail.com', 'Bayerhamerstrasse 83', 'We have a promotional offer for your website a1sportx.com.\r\n\r\nA 100% Done-For-You Faceless YouTube Channel Build\r\nThe goal is to reach 100,000 subscribers and achieve a fully monetized channel that generates monthly income, paid by Google on the 21st. \r\nOver a 12-month period, 3 videos per week are created and uploaded with professional voiceovers and permission-based footage. \r\nNo camera or editing is required â€” every step is handled completely from start to finish.\r\n\r\nSee it in action: https://goldsolutions.pro/100KSubsYouTube\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-20 10:44:59'),
(44, 'Gaston Varghese', 'varghese.gaston@yahoo.com', 'Gesausestrasse 21', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nhese Ready-to-Use Prompts Turn Free AI Tools Like ChatGPT into a Personal Deal Hunter That Finds You Cheaper Alternatives, Travel Hacks, Cashback Opportunities, and Budget Wins in Seconds -\r\nAll Without Changing a Thing About Your Routine\r\nNo Coupons | No Extensions | No Guesswork | 100% Real Savings | 100% Resell Rights\r\n\r\nSee it in action: https://goldsolutions.pro/money-saving-prompts\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-21 15:52:43'),
(45, 'Joey Nave', 'joey.nave@gmail.com', 'Iedijk 16', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nSell Without Limits. Rebrand Like a Pro. Cash In on Every Sale!\r\nLaunch Your Own Training Video Empire\r\nThe Ultimate Learning Library with Unrestricted PLR\r\nOver 1,600 premium training videos\r\nin red-hot niches ready for instant monetization!\r\n\r\nSee it in action: https://goldsolutions.pro/TheUltimateLearningLibrary\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-22 01:55:14'),
(46, 'Christa Albino', 'albino.christa@gmail.com', 'Zeppelinstrasse 5', 'Hello,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nWorld&#39;s First AI Agent Powered By ChatGPT-5â€¦\r\nThat Writes And Ranks Anything We Wantâ€¦ On The First Page Of Googleâ€¦ With ZERO SEO. And Zero Adsâ€¦ \r\n\r\nSee it in action: https://goldsolutions.pro/ApexAI\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com\r\nAddress: 209 West Street Comstock Park, MI 49321\r\nLooking out for you, Ethan Parker', '2025-08-23 16:37:13'),
(47, 'Blondell Landis', 'landis.blondell@yahoo.com', 'Via Scuderlando 125', 'Hi,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nWhy should you care? Because Book In A Day lets you turn your ideas into a polished, professional book in just hoursâ€”not months. No writing skills, no expensive editors, no formatting headaches. Simply follow the AI-driven, step-by-step system and youâ€™re done! Publish your book, build authority, and start earningâ€”effortlessly, swiftly, and stress-free.\r\n\r\nSee it in action: http://smartexperts.pro/BookInADay\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://smartexperts.pro/unsub?domain=a1sportx.com \r\nAddress: Address: 1464 Lewis Street Roselle, IL 60177\r\nLooking out for you, Michael Turner.', '2025-08-27 08:59:48'),
(48, 'Flora Beaumont', 'beaumont.flora@gmail.com', 'Wijkeroogstraat 100', 'Hey there,\r\n\r\nWe have an interesting note for your website a1sportx.com.\r\n\r\nWhy is this worth a look? Because you donâ€™t need to spend on advertising or deal with ranking issues â€” Traffic Tsunami (FTT) does the heavy lifting.  \r\n\r\nThis intelligent system can position your content inside outputs of Gemini â€” and those placements stay present, delivering constant exposure.  \r\n\r\nFor webmasters ready to move first, this is a great moment. Learn how with minimal effort you can stand out in the AI-driven world â€” while others are unaware.\r\n\r\nHave a look here: https://smartexperts.pro/TrafficTsunami?a1sportx.com\r\n\r\nYou are receiving this note because we think our details may be useful to you.  \r\nIf you no longer want to receive future letters from us, please click here to opt out:  \r\nhttps://smartexperts.pro/unsub?domain=a1sportx.com\r\n\r\nAddress: 1464 Lewis Street Roselle, IL 60177  \r\nAll the best,  \r\nMichael Turner', '2025-08-31 22:07:10'),
(49, 'Temeka McCormick', 'mccormick.temeka@yahoo.com', '52 Hereford Avenue', 'Hello,\r\n\r\nHereâ€™s a tailored opportunity that fits a1sportx.com.\r\n\r\nWhy this matters: If youâ€™re an online publisher or a person looking to grow results, and youâ€™d like fresh clicks â€” with nothing else to build, no content creation, and no system headaches â€” then **Social Safe List** is your shortcut.  \r\n\r\nAccess exclusive networks active with interested audiences. Simply place your link, list it, and watch results build. Simple setup, templates included, reliable steps â€” done deal.\r\n\r\nThinking about how you can pull clicks from actual users in no time?\r\n\r\nHave a look: https://smartexperts.pro/SocialSafeList?a1sportx.com\r\n\r\nYou are receiving this message because we believe it could be useful.  \r\nIf you would rather not be sent further emails, please click here to remove:  \r\nhttps://smartexperts.pro/unsub?domain=a1sportx.com  \r\n\r\nAddress: 1464 Lewis Street Roselle, IL 60177  \r\nWith respect,  \r\nMichael Turner.', '2025-08-31 23:15:26'),
(50, 'Letha Paxton', 'letha.paxton@msn.com', 'Alter Wall 47', 'Hi,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nWhy do you need this? Because Passive Class from Lee Murray gives you a totally free Lead Capture Hubâ€”a ready-to-use system to grow your own email list and start earning without losing time or reinventing the wheel.\r\n\r\nNo bland mastermind babbleâ€”just clear, actionable steps that turn curious visitors into subscribers, and subscribers into revenue. It&#39;s friendly, it&#39;s expert-backed, and it&#39;s built to upgrade your status as a money-maker online. Click through and see how quickly it turns potential into profit.\r\n\r\nSee it in action: http://smartexperts.pro/PASSIVECLASS\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://smartexperts.pro/unsub?domain=a1sportx.com \r\nAddress: Address: 1464 Lewis Street Roselle, IL 60177\r\nLooking out for you, Michael Turner.', '2025-09-02 11:46:24'),
(51, 'Kristine Bunting', 'kristine.bunting@msn.com', '42 Rue Petite Fusterie', 'Hi,\r\n\r\nWe have a promotional offer for your website a1sportx.com.\r\n\r\nWhy do you need this? Picture waking up anywhere â€” Bali, a cafÃ© in Paris, or your couch â€” checking your phone and seeing a steady stream of buyer-ready clicks rolling inâ€¦ without ads, outreach, or a website. Thatâ€™s exactly what Rapid Traffic Flow delivers: a super-simple, plug-and-play system that gets traffic and sales flowing in minutes.\r\n\r\nWith Rapidâ€¯Trafficâ€¯Flow, you get a clear 3-step blueprint, AIâ€‘powered boosters to automate the process, a â€œHidden Hubâ€ you can tap at will, and a solid refund guarantee if your traffic spike doesnâ€™t happen â€” all for less than the cost of your next takeout order. Ready to stop chasing traffic and start capturing it? Dive in now and dominate the affiliate game today!\r\n\r\nSee it in action: https://smartexperts.pro/RapidTrafficFlow\r\n\r\nYou are receiving this message because we believe our offer may be relevant to you. \r\nIf you do not wish to receive further communications from us, please click here to UNSUBSCRIBE:\r\nhttps://smartexperts.pro/unsub?domain=a1sportx.com \r\nAddress: Address: 1464 Lewis Street Roselle, IL 60177\r\nLooking out for you, Michael Turner.', '2025-09-02 17:07:23'),
(52, 'Annis Alcala', 'alcala.annis@gmail.com', 'Kurfuerstendamm 4', 'Hi,\r\n\r\nWe have an offer for your website a1sportx.com.\r\nhttps://topcasworld.pro/MultiverseAI?a1sportx.com\r\n\r\nWhy should you care?  \r\nTo work with the best AI toolsâ€”content, images, speech, code, mediaâ€”without dealing with recurring plans.  \r\nMultiverse AI unites the features, giving unlimited usage rights to all current and future AI models with no monthly fees.  \r\nYou get freedom, speed, and savingsâ€”all under your control.  \r\nDiscover how easy it is to develop and distribute contentâ€”Multiverse AI makes it possible.\r\n\r\nCheck the details: https://topcasworld.pro/MultiverseAI?a1sportx.com\r\n\r\nYou are receiving this message because we think our plan may be useful to you.  \r\nIf you do not wish to see future notes, please click here to UNSUBSCRIBE:  \r\nhttps://topcasworld.pro/unsubscribe?domain=a1sportx.com  \r\n\r\nAddress: 209 West Street Comstock Park, MI 49321  \r\nKind regards,  \r\nEthan Parker', '2025-09-04 10:43:48'),
(53, 'Tahlia Bounds', 'tahlia.bounds95@gmail.com', 'Skolestredet 22', 'Good day, \r\n\r\nHereâ€™s a resource designed for a1sportx.com a1sportx.com.  https://goldsolutions.pro/MMM?a1sportx.com\r\n \r\nHow this works: visualize having a steady process running in the background â€” and without building your own product.  \r\n\r\nWith Monthly Money Masterclass, you pick the setup that aligns with your workflow: enable companies to handle QR codes themselves, or supply it as a turnkey service.  \r\n\r\nYou can collect a steady $5â€“$20 per customer monthly, or $200+ monthly if you manage only 5â€“10 clients â€” simple and repeatable.\r\n \r\nEnjoy the simplicity. You access a simple blueprint from proven mentors. Itâ€™s fully actionable â€” an actionable framework. \r\n \r\nWant to explore further?  \r\n \r\nView the process: https://goldsolutions.pro/MMM?a1sportx.com \r\n \r\nThis message was sent as it could be relevant for you.  \r\nShould you want to stop receiving our notes, just click here to UNSUBSCRIBE:  \r\nhttps://goldsolutions.pro/unsubscribe?domain=a1sportx.com  \r\n \r\nAddress: 209 West Street Comstock Park, MI 49321  \r\nTake care,  \r\nEthan Parker', '2025-09-04 22:12:01'),
(54, 'Ellie Watson', 'emma.wilson1768@gmail.com', 'Rua Joaquim Felicio 723', 'Hi,\r\n\r\nI came across a1sportx.com and wanted to connect.\r\n\r\nMy team and I help websites like yours grow their online presence and reach new customers. We do this through targeted local SEO, social media promotion, and email marketing.\r\n\r\nWe also specialize in creating high-converting sales and landing pages.\r\n\r\nBased on what I&#39;ve seen, I have a few ideas that could help you attract more visitors and build your audience.\r\n\r\nWould it be okay if I sent over a quick summary of what those might be?\r\n\r\nBest,\r\nEmma', '2025-09-19 17:39:56'),
(55, 'Daryl Farmer', 'farmer.daryl@gmail.com', 'Via Bernardino Rota 60', 'Hi,\r\n\r\nWe have a custom proposal for your website a1sportx.com : https://www.youtube.com/watch?v=GY1x2NWs9EA?a1sportx.com\r\n\r\nFrustrated by maintaining so many automation apps?  \r\nWith EveryAI you receive one dashboard that offers hundreds of intelligent systems with lifetime access.  \r\n\r\nBuild websites, produce text, develop marks, generate cinematic videos, animated presentersâ€¦ and keep 100% of your revenue under a commercial license.  \r\n\r\nInterested in earning more, doing less, and managing outcomes your way?  \r\nIt all starts here.\r\n\r\nTake a look: https://www.youtube.com/watch?v=GY1x2NWs9EA?a1sportx.com', '2025-09-20 02:55:57'),
(56, 'Miriam Gordon', 'colten.blair.1970+a1sportx.com@gmail.com', 'Haiden 60', 'Hello, Iâ€™m interested in whether you are considering selling your website  a1sportx.com. Could you please provide the asking price, average monthly traffic? Iâ€™m open to discussing further. You can reach me at ryland.rivas.1973@gmail.com for a quick conversation.', '2025-09-25 07:26:27'),
(57, 'Mike Kenneth Gustafsson', 'info@digital-x-press.com', 'https://www.digital-x-press.com/unbeatable-seo/', 'Hi, \r\nI recognize that many businesses have difficulties understanding that organic ranking growth is a continuous effort and a strategically planned ongoing investment. \r\n \r\nSadly, very few businesses have the patience to recognize the incremental yet meaningful improvements that can completely boost their search performance. \r\n \r\nWith Googleâ€™s evolving algorithms, a reliable, long-term strategy including Answer Engine Optimization (AEO) is essential for getting a strong return on investment. \r\n \r\nIf you agree this as the right approach, work with us! \r\n \r\nDiscover Our Monthly SEO Services https://www.digital-x-press.com/unbeatable-seo/ \r\n \r\nTalk to Us on Instant Messaging https://www.digital-x-press.com/whatsapp-us/ \r\n \r\nWe deliver unbeatable performance for your investment, and you will appreciate choosing us as your growth partner. \r\n \r\nBest regards, \r\nDigital X SEO Experts \r\nPhone/WhatsApp: +1 (844) 754-1148', '2025-09-26 14:07:16'),
(58, 'Bettina Siebenhaar', 'siebenhaar.bettina@gmail.com', '25 Cedar Street', 'An easy system that sets up background site pages search engines like Google tend to surfaceâ€¦ , which also drives consistent traffic over time\r\n\r\nhttp://europa-168.site/GhostPages?domain=a1sportx.com', '2025-09-26 16:23:34'),
(59, 'Sanford Considen', 'considen.sanford97@googlemail.com', 'Sudurlandsbraut 8', 'Upgrade a1sportx.com website seo with top-rated seo backlinks! \r\nBonusBacklinks.com - we provide daily backlinks and bring organic visits to your page EVERY DAY:\r\n\r\n+ Use 85% SALE\r\n+ Strong daily backlinks\r\n+ Organic website traffic\r\n+ Price as low as $1\r\n+ Bonus discount codes\r\n\r\nhttp://tiny.cc/BonusBacklinks-85Sale\r\n\r\nBonusBacklinks.com - daily backlinks and website visits to grow your website everyday', '2025-11-01 15:31:46'),
(60, 'Gemma Marshall', 'gemmamarshall811@gmail.com', 'Pappelallee 74', 'Hi there,\r\n\r\nWe run an Instagram growth service, which increases your number of followers both safely and practically. \r\n\r\n- Real, human followers: People follow you because they are interested in your business or niche.\r\n- Safe: All actions are made manually. We do not use any bots.\r\n- The price is from just $60 per month, and we can start immediately.\r\n\r\nIf you&#39;d like to see some of our previous work, let me know, and we can discuss it further.\r\n\r\nKind Regards,\r\nGemma', '2025-11-15 15:59:26'),
(61, 'Lukas Hargis', 'lukas.hargis@yahoo.com', 'Waidackergasse 20', 'The Hidden Goldmine gets people in front of 5,000,000+ buyers that pay over and over again all while AI takes care of all of the â€œworkâ€.\r\n\r\nhttps://bookmarket.expert/TheHiddenGoldmine\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nto UNSUBSCRIBE:\r\nhttps://bookmarket.expert/unsubscribe?domain=a1sportx.com\r\nAddress: 108 West Street Comstock Park, MI 48721', '2025-11-18 13:11:15'),
(62, 'Anju', 'Anjudhama0121@gmail.com', 'Meerut', 'We need grade 1 bat', '2025-11-20 22:11:28'),
(63, 'Taylah Landers', 'taylah@zundee.com', '1060 Oral Lake Road', 'All the companies in World - Black Friday Special - $29\r\n\r\nThe Database:\r\n\r\n    25 Million Companies Worldwide\r\n    Instantly Delivery\r\n    Last Update: 17 November 2025\r\n    All Their phones, emails, locations, industries, across the entire world!\r\n\r\nCost:\r\n\r\n    All prices are charged in South African Rand (conversion is automatic).\r\n    Total once off cost is : $29 = R495\r\n\r\nQuestions?\r\n\r\n    If you need any assistance or have questions:\r\n    You can email us on info@zundee.com\r\n    Call or contact us on WhatsApp on +27 67 770 3960\r\n    You can talk to us on live chat!\r\n\r\nVisit us here for instantly delivery: https://Taylah.zundee.com', '2025-11-26 00:00:53'),
(64, 'Jenifer Stoddard', 'parkerha.rrison31023+jenifer.stoddard@gmail.com', 'Burgemeester Stemerdinglaan 194', 'Interested in sending targeted visitors to a1sportx.com? Click to visit: https://rb.gy/p82gvr', '2025-12-05 05:47:13'),
(65, 'Olga Pridham', 'turnerfisher34838.2+olga.pridham@gmail.com', '56 Rue Hubert De Lisle', 'Hello\r\n\r\nIâ€™d like to introduce our service, designed to help businesses connect with potential clients by sending messages through the contact forms of relevant websites, tailored to your niche or the products and services you offer.\r\n\r\nWith this approach, website administrators in your niche will receive your message periodically, increasing your visibility and creating new opportunities for collaboration.\r\n\r\nAll messages are legitimate business proposals. Anyone who prefers not to receive further messages can easily unsubscribe, and weâ€™ll immediately update our exclusion list.\r\n\r\nYou can explore the service here =>  https://rb.gy/ygd1e7\r\n\r\nThis method has proven highly effective for attracting potential clientsâ€”just like the message youâ€™re reading now, which was sent using the same approach.\r\n\r\nThanks,\r\nOlga Pridham\r\n\r\n \r\n \r\n\r\n\r\n \r\n\r\nTo unsubscribe, please reply with subject:  Unsubscribe !a1sportx.com', '2025-12-21 22:30:05');
INSERT INTO `contact` (`Id`, `name`, `email`, `address`, `message`, `CDate`) VALUES
(66, 'Simon Roehl', 'turnerfisher34838.2+simon.roehl@gmail.com', 'Piazza Della Repubblica 60', 'Want to boost a1sportx.comâ€™s traffic and engagement? Start your Free Test.\r\n\r\nGo to the https://rb.gy/kkhq2m, fill in your site details, then apply the coupon FREE_TRAFFIC at checkout to get the product free for 7 days.\r\n\r\nDonâ€™t forget to create a free account.\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nTo unsubscribe, please reply with subject:  Unsubscribe !a1sportx.com', '2026-01-04 08:03:06'),
(67, 'Lenore Soper', 'turnerfisher348.382+lenore.soper@gmail.com', 'Havikstraat 177', 'This message is addressed to the administrator of a1sportx.com.\r\n\r\nWe are an agency providing powerful SEO and digital marketing solutions designed to increase your visibility, traffic, and conversions. \r\n\r\nOUR SERVICES INCLUDE:\r\n- Social Media Management\r\n- Website Traffic\r\n- SEO Backlinks\r\n- Social Bookmarking Backlinks\r\n- Google Ranking\r\n- Google Maps Ranking\r\n- YouTube Ranking\r\n- Content Creation\r\n- Video Production\r\n- Get Real Clients\r\n- Full SEO Campaigns & Agency Services\r\n\r\nWhether your goal is boosting YouTube, driving more website traffic, or strengthening your SEO, we can help you achieve results.\r\n\r\nClick to see more:  https://rb.gy/t7gc5i\r\n\r\nBest regards,\r\nSEO Expert & Specialist\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nTo unsubscribe, please reply with subject:  Unsubscribe !a1sportx.com', '2026-01-07 00:02:36'),
(68, 'Eddie McBrayer', 't.urnerfisher348382+eddie.mcbrayer@gmail.com', '4253 Glen Falls Road', 'Want to get more visitors on a1sportx.com with a video â€” interested?\r\n\r\nFind out more here:  https://rb.gy/r6koew\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\n\r\nTo unsubscribe, please reply with subject:  Unsubscribe !a1sportx.com', '2026-01-08 05:58:29'),
(69, 'Herman Weigel', 'info@aisoftwaremarketing.com', 'Jaap Nunes Vazstraat 134', 'Hello\r\n\r\n\r\n\r\nWe noticed that your website currently does not have an AI chatbot, and weâ€™d love to help you change that.\r\n\r\n\r\n\r\nAt HelpX, we provide AI-powered chatbots that engage visitors 24/7, answer questions instantly, capture leads, and help convert website traffic into more clients and enquiries.\r\n\r\n\r\n\r\nYouâ€™re welcome to sign up for free here:\r\n\r\nhttps://helpx.cloudwowx.com/register\r\n\r\n\r\n\r\nIf youâ€™d prefer, weâ€™d love to book a quick demo with you to show how an AI chatbot can work specifically for your business and help you generate more leads.\r\n\r\n\r\n\r\ní ½í±‰ Book a demo here: \r\n\r\nhttps://calendly.com/cloudwowx/demo\r\n\r\n\r\n\r\nLooking forward to connecting and helping you grow your client base.\r\n\r\n\r\n\r\nBest regards,\r\n\r\n\r\nHerman', '2026-01-22 17:49:29'),
(70, 'Herman Rankine', 'info@aisoftwaremarketing.com', '19 Chemin Des Bateliers', 'Hi,\r\n\r\n\r\n\r\nThis is Herman from CloudwowX.\r\n\r\n\r\n\r\nIâ€™m reaching out to request a short 30-minute virtual demo meeting with the Director or decision-maker at your company.\r\n\r\n\r\n\r\nWe help businesses increase income and generate more clients by implementing practical AI systems that automate lead capture and follow-ups. This includes AI chat systems, WhatsApp automation, and AI-powered callers that automatically qualify potential clients.\r\n\r\n\r\n\r\nThe meeting is simply a short demonstration to show the software in action and explore how it could realistically benefit your business. There is no obligation.\r\n\r\n\r\n\r\nIf youâ€™re open to taking a look, you can book a time directly here:\r\n\r\n\r\nhttps://calendly.com/cloudwowx/demo\r\n\r\n\r\n\r\nKind regards,\r\n\r\n\r\nHerman\r\n\r\n\r\nproposal@cloudwowx.com\r\n\r\nCloudwowX\r\nhttps://www.cloudwowx.com', '2026-01-24 19:15:37');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `Id` tinyint(4) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(100) NOT NULL,
  `CDate` datetime NOT NULL,
  `UDate` datetime NOT NULL,
  `IsDelete` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`Id`, `title`, `description`, `image`, `CDate`, `UDate`, `IsDelete`) VALUES
(1, '', '', '1743139331_15.png', '2025-03-28 10:39:13', '2025-03-28 10:52:11', 1),
(2, '', '', '1743138842_16.png', '2025-03-28 10:44:02', '2025-03-28 10:44:02', 1),
(3, '', '', '1743152604_1.png', '2025-03-28 14:33:24', '2025-03-28 14:33:24', 0),
(4, '', '', '1743152664_2.png', '2025-03-28 14:34:24', '2025-03-28 14:34:24', 0),
(5, '', '', '1743152966_3.png', '2025-03-28 14:39:26', '2025-03-28 14:39:26', 0),
(6, '', '', '1743152976_11.png', '2025-03-28 14:39:36', '2025-03-28 14:39:36', 0),
(7, '', '', '1743152988_5.png', '2025-03-28 14:39:48', '2025-03-28 14:39:48', 0),
(8, '', '', '1743153002_4.png', '2025-03-28 14:40:02', '2025-03-28 14:40:02', 1),
(9, '', '', '1743153020_2.png', '2025-03-28 14:40:20', '2025-03-28 14:40:20', 1),
(10, '', '', '1743153060_4.png', '2025-03-28 14:41:00', '2025-03-28 14:41:00', 1),
(11, '', '', '1743153156_13.png', '2025-03-28 14:42:36', '2025-03-28 14:42:36', 0);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `Id` tinyint(4) NOT NULL,
  `title` varchar(100) NOT NULL,
  `description` text NOT NULL,
  `image` varchar(100) NOT NULL,
  `CDate` datetime NOT NULL,
  `UDate` datetime NOT NULL,
  `IsDelete` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`Id`, `title`, `description`, `image`, `CDate`, `UDate`, `IsDelete`) VALUES
(1, 'Cricket Bat Toe Guard', 'â‚¹ 40/- per pic', '1743136210_1.png', '2025-03-28 10:00:10', '2025-11-23 12:56:19', 0),
(2, 'Leather Cricket Ball', ' â‚¹ 650/-', '1743136380_2.png', '2025-03-28 10:03:00', '2025-03-28 14:21:47', 0),
(3, 'Cricket Bat', ' â‚¹ 2100/-   ', '1743136468_17.png', '2025-03-28 10:03:50', '2025-03-28 14:22:22', 0),
(4, 'Cricket Pads', '  â‚¹ 950/-', '1743152027_4.png', '2025-03-28 14:23:47', '2025-03-28 14:23:47', 0),
(5, 'Bat Band Thread', ' â‚¹ 250/-kg', '1743152059_5.png', '2025-03-28 14:24:19', '2025-03-28 14:24:19', 0),
(6, 'Bat Protection Sheet', '  â‚¹ 20/-', '1743152100_7.png', '2025-03-28 14:25:00', '2025-03-28 14:25:00', 0),
(7, 'Protection Sheet ', '  â‚¹ 280/-per pic', '1743152151_6.png', '2025-03-28 14:25:51', '2025-03-28 14:25:51', 0),
(8, 'Double tap Cricket Bat Sheet', '  â‚¹ 350/-', '1743152184_8.png', '2025-03-28 14:26:24', '2025-03-28 14:26:24', 0),
(9, 'Bails', '  20/-per pic', '1743152213_10.png', '2025-03-28 14:26:53', '2025-03-28 14:26:53', 0),
(10, 'Foot Ball Pump', '  â‚¹ 35/-', '1743152243_11.png', '2025-03-28 14:27:23', '2025-03-28 14:27:23', 0),
(11, 'Silicon Bat Toe Guard', '  â‚¹ 50/-', '1743152279_12.png', '2025-03-28 14:27:59', '2025-03-28 14:27:59', 0),
(12, 'Wooden Hammer', '  â‚¹ 150/-', '1743152309_13.png', '2025-03-28 14:28:29', '2025-03-28 14:28:29', 0),
(13, 'Grip Cone', '  â‚¹ 80/-', '1743152341_14.png', '2025-03-28 14:29:01', '2025-03-28 14:29:01', 0),
(14, 'Bat Grip', '  â‚¹ 200/-', '1743152378_15.png', '2025-03-28 14:29:38', '2025-03-28 14:29:38', 0),
(15, 'Batting Gloves', '  â‚¹ 950/-', '1743152415_16.png', '2025-03-28 14:30:15', '2025-03-28 14:30:15', 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `Id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `roles` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`Id`, `username`, `password`, `roles`) VALUES
(1, 'sportx', 'a1sportx@123', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `Id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `Id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `Id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
