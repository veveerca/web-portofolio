USE portofolio_verocana;

-- Set Bawaslu
UPDATE projects SET category = 'Bawaslu' WHERE title LIKE '%bawaslu%' OR description LIKE '%bawaslu%';

-- Set GSA
UPDATE projects SET category = 'Google Student Ambassador' WHERE title LIKE '%google%' OR description LIKE '%google%';

-- Set Tiolpisan
UPDATE projects SET category = 'Tiolpisan' WHERE title LIKE '%tiolpisan%' OR description LIKE '%tiolpisan%' OR title LIKE '%organisa%';

-- Everything else defaults to 'Campus Projects'
