USE superhero;

-- Vista para mostrar la cantidad de superheroes por publisher
CREATE VIEW view_superhero_publisher AS
SELECT
    PB.publisher_name AS publisher,
    COUNT(SH.publisher_id) AS total
FROM superhero SH
LEFT JOIN publisher PB ON PB.id = SH.publisher_id
WHERE PB.id IN (4, 13, 3, 5, 10)
GROUP BY SH.publisher_id, PB.publisher_name;
select * from view_superhero_publisher

-- Vista para mostrar superhero por  alineamiento
CREATE VIEW view_superhero_alignment AS
SELECT
    a.alignment,
    COUNT(SH.alignment_id) AS total
FROM superhero SH
LEFT JOIN alignment a ON a.id = SH.alignment_id
WHERE a.id IN (1, 2, 3)
GROUP BY SH.alignment_id, a.alignment;
select * from view_superhero_alignment


-- Vista para mostrar superhero por gender
CREATE VIEW view_superhero_gender AS
SELECT
    g.gender,
    COUNT(SH.gender_id) AS total
FROM superhero SH
LEFT JOIN gender g ON g.id = SH.gender_id
WHERE g.id IN (1, 2, 3)
GROUP BY SH.gender_id, g.gender;
select * from view_superhero_gender

