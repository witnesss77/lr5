-- Лабораторная работа № 5. Импортировать файл через phpMyAdmin (вкладка "Импорт").
-- Создание БД и 10 записей для демонстрации динамической страницы.
CREATE DATABASE IF NOT EXISTS `lab5_data`
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `lab5_data`;

CREATE TABLE IF NOT EXISTS `terms` (
  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `definition` TEXT NOT NULL,
  `image` VARCHAR(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_term_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO `terms` (`name`, `definition`, `image`) VALUES
('PHP', 'Серверный язык программирования, который используется для создания динамических веб-страниц.', 'php.svg'),
('MySQL', 'Система управления реляционными базами данных, поддерживающая язык SQL.', 'mysql.svg'),
('База данных', 'Организованное хранилище взаимосвязанных данных, предназначенное для удобного поиска и изменения информации.', 'database.svg'),
('СУБД', 'Программное обеспечение для создания, хранения, изменения и управления базами данных.', 'dbms.svg'),
('Таблица', 'Структура реляционной базы данных, состоящая из строк и столбцов.', 'table.svg'),
('Запись', 'Одна строка таблицы, содержащая данные об одном объекте.', 'record.svg'),
('Поле', 'Столбец таблицы, описывающий определённое свойство объекта.', 'field.svg'),
('SQL', 'Язык структурированных запросов для работы с данными в реляционных базах данных.', 'sql.svg'),
('Первичный ключ', 'Поле или набор полей, однозначно определяющих каждую запись таблицы.', 'primary-key.svg'),
('Внешний ключ', 'Поле или набор полей, ссылающихся на ключ другой или той же таблицы.', 'foreign-key.svg');
