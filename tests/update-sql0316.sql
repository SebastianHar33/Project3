CREATE TABLE `admins` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT '1',
  `created` datetime NOT NULL,
  `modified` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4;

INSERT INTO `easywork`.`admins` (`id`, `username`, `password`, `email`, `full_name`,  `active`, `created`, `modified`) VALUES (1, 'admin', '$2y$10$8oYw/0pVjWxWmaemXnXuYu3DG4lFbjfrBtHM5hNJhvMd1OP91z4K6', 'admin@example.com', 'super_admin',  1, '2025-03-16 21:39:05', '2025-03-16 21:39:05');
