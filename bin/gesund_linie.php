<?php
/* Angaben fuer den Healthcheck (bin/healthcheck, gesund.php). */
return array(
    'name' => 'Alexa NG',
    'bibliothek' => 'html/ax_lib.php',
    'lage' => 'ax_gesund_lage',
    'takt' => array('cron.01min', 'cron.05min'),
    'konfig' => array('alexang.json' => '.backup.json'),
    'vorher' => function () { ax_nur_lesen(true); },
);
