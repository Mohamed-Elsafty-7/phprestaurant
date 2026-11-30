-- Food & Recipes website database
-- Import this file in phpMyAdmin. It creates the food_recipes database and sample content.
CREATE DATABASE IF NOT EXISTS `food_recipes`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `food_recipes`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `posts`;
DROP TABLE IF EXISTS `categories`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `categories` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(80) NOT NULL,
  `description` VARCHAR(500) NOT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_categories_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `posts` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `content` TEXT NOT NULL,
  `ingredients` TEXT NOT NULL,
  `instructions` MEDIUMTEXT NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `category_id` INT UNSIGNED NOT NULL,
  `prep_time` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `cook_time` SMALLINT UNSIGNED NOT NULL DEFAULT 0,
  `servings` TINYINT UNSIGNED NOT NULL DEFAULT 1,
  `difficulty` ENUM('easy','medium','hard') NOT NULL DEFAULT 'easy',
  `status` ENUM('draft','published') NOT NULL DEFAULT 'draft',
  `views` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_posts_category` (`category_id`),
  KEY `idx_posts_status_created` (`status`,`created_at`),
  CONSTRAINT `fk_posts_category`
    FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
    ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categories` (`id`, `name`, `description`) VALUES
(1, 'Italian Favorites', 'Pizza, pasta, and comforting dishes inspired by Italian kitchens.'),
(2, 'Mediterranean Meals', 'Fresh vegetables, herbs, olive oil, and bright Mediterranean flavors.'),
(3, 'Vegetarian Ideas', 'Colorful meat-free dishes made with satisfying everyday ingredients.'),
(4, 'Quick & Easy', 'Simple recipes for busy days without compromising on flavor.');

INSERT INTO `posts`
(`id`,`title`,`content`,`ingredients`,`instructions`,`image`,`category_id`,`prep_time`,`cook_time`,`servings`,`difficulty`,`status`,`views`) VALUES
(1,
 'Classic Pepperoni Pizza',
 'A homemade pizza with a crisp golden base, rich tomato sauce, melted mozzarella, and savory pepperoni. Perfect for a cozy dinner or sharing with friends.',
 '1 pizza dough (about 300 g)\n1/2 cup tomato pizza sauce\n1 1/2 cups shredded mozzarella\n80 g pepperoni slices\n1 tbsp olive oil\n1/2 tsp dried oregano\nA little flour for rolling',
 'Preheat the oven to 230°C (450°F) and warm a baking tray or pizza stone.\nRoll the dough on a lightly floured surface into a 30 cm circle.\nSpread the tomato sauce over the dough, leaving a small border around the edge.\nAdd mozzarella and arrange the pepperoni slices on top.\nBrush the edge with olive oil and sprinkle with oregano.\nBake for 10–14 minutes until the crust is golden and the cheese is bubbling. Rest for 2 minutes, slice, and serve.',
 'istockphoto-483367738-612x612.jpg',1,20,14,3,'easy','published',12),
(2,
 'Turkish Stuffed Eggplant',
 'Tender eggplants filled with a fragrant tomato and herb mixture. This comforting Mediterranean-style dish is full of flavor and looks beautiful on the table.',
 '2 medium eggplants\n250 g ground beef (or cooked lentils)\n1 small onion, finely chopped\n2 tomatoes, diced\n1 green pepper, diced\n2 garlic cloves, minced\n2 tbsp olive oil\n1 tbsp tomato paste\n2 tbsp chopped parsley\nSalt, black pepper, and cumin to taste',
 'Heat the oven to 190°C (375°F). Cut a lengthwise slit in each eggplant and brush the skin with a little olive oil.\nBake the eggplants for 20 minutes until slightly softened.\nMeanwhile, cook the onion and green pepper in olive oil until tender.\nAdd garlic and ground beef, then cook until browned. Stir in tomatoes, tomato paste, parsley, and seasonings.\nOpen the eggplants gently and spoon the filling inside.\nAdd a splash of water to the baking dish and bake for another 20–25 minutes. Serve warm.',
 'turkish-stuffed-eggplants-with-ground-beef-vegetables-baked-with-tomato-sauce.jpg',2,20,45,4,'medium','published',8),
(3,
 'Mediterranean Stuffed Peppers',
 'Sweet bell peppers filled with rice, herbs, tomatoes, and a touch of olive oil. A colorful one-dish meal that is easy to adapt for a vegetarian table.',
 '4 medium bell peppers\n1 cup rice, rinsed\n1 small onion, chopped\n1 tomato, diced\n2 tbsp chopped parsley and dill\n2 tbsp olive oil\n1 tbsp tomato paste\n1 1/2 cups vegetable stock\nSalt, black pepper, and dried mint',
 'Wash the peppers, cut off the tops, and remove the seeds.\nCook the onion in olive oil for 3 minutes. Add the rice, tomato, herbs, tomato paste, and seasonings.\nStir in half a cup of stock and cook for 5 minutes. The rice should remain firm.\nFill each pepper about three-quarters full and arrange them upright in a deep baking dish.\nPour the remaining stock around the peppers, cover the dish, and bake at 190°C (375°F) for 35 minutes.\nUncover and bake for another 10 minutes. Let rest briefly before serving.',
 'top-view-cooked-bell-peppers-with-different-seasonings-dark-grey-surface-food-dolma-vegetable-meal-beef.jpg',3,20,45,4,'medium','published',6),
(4,
 'Tomato, Olive & Mozzarella Pizza',
 'A bright pizza topped with juicy tomatoes, briny olives, and stretchy mozzarella. Finish with oregano and olive oil for a simple crowd-pleaser.',
 '1 pizza dough\n1/2 cup tomato sauce\n1 cup shredded mozzarella\n1/2 cup sliced black olives\n1 tomato, thinly sliced\n1 tbsp olive oil\n1/2 tsp dried oregano\nFresh basil leaves (optional)',
 'Preheat the oven to 230°C (450°F). Place a baking tray inside to heat.\nStretch the dough into a round base on baking paper.\nSpread tomato sauce evenly, then add mozzarella.\nArrange tomato slices and olives over the cheese.\nDrizzle with olive oil and sprinkle with oregano.\nBake for 10–13 minutes until the crust is crisp and the cheese has melted. Finish with fresh basil and serve hot.',
 'pizza-pizza-filled-with-tomatoes-salami-olives.jpg',4,15,13,3,'easy','published',10);
