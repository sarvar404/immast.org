ALTER TABLE `course_interest`
  ADD COLUMN `source_page` VARCHAR(100) NOT NULL DEFAULT 'training-courses' AFTER `inquiry`;
