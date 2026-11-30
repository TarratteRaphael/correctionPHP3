<?php declare(strict_types=1);

namespace LaManu\DateTime;

use DateTimeImmutable;
class DateTime 

{
        private DateTimeImmutable $date;
        public function formatFR(DateTimeImmutable $date) {
            $date = new DateTimeImmutable('now', new DateTimeZone('Europe/Paris'));

            echo $date->format('d/m/Y');
        }
    }