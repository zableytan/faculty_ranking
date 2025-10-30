CREATE TABLE `area1_responses` (
  `id` int(11) NOT NULL,
  `master_degree` int(11) DEFAULT 0,
  `phd_degree` int(11) DEFAULT 0,
  `advance_training` int(11) DEFAULT 0,
  `research_publication` int(11) DEFAULT 0,
  `professional_affiliation` int(11) DEFAULT 0,
  `honors_recognitions` int(11) DEFAULT 0,
  `total` int(11) DEFAULT 0,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;