#!/bin/bash
./vendor/bin/sail exec mysql mysql -uroot -p
GRANT ALL PRIVILEGES ON customers.* TO 'sail'@'%';

FLUSH PRIVILEGES;

EXIT;
