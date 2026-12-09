CREATE TABLE tasks (
    id BIGINT AUTO_INCREMENT NOT NULL,
    task VARCHAR(255) NOT NULL,
    datetime_start DATETIME NULL,
    datetime_end DATETIME NULL,
    datetime_added DATETIME DEFAULT NOW() NOT NULL,
    PRIMARY KEY (id)
)
