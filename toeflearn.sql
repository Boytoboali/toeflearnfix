ALTER TABLE learning_material_examples
ADD COLUMN section ENUM(
'correct_usage',
'common_mistake'
) NOT NULL AFTER material_id;

ALTER TABLE learning_material_examples
ADD COLUMN correct_text TEXT NULL AFTER section;

ALTER TABLE learning_material_examples
ADD COLUMN incorrect_text TEXT NULL AFTER correct_text;

ALTER TABLE learning_material_examples
ADD COLUMN explanation TEXT NULL AFTER incorrect_text;