<?php

require_once 'vendor/autoload.php';

use Carbon\Carbon;

echo "Test des jours de la semaine:\n";
echo "28/07/2025: " . Carbon::parse('2025-07-28')->format('l') . "\n";
echo "29/07/2025: " . Carbon::parse('2025-07-29')->format('l') . "\n";
echo "30/07/2025: " . Carbon::parse('2025-07-30')->format('l') . "\n";
echo "31/07/2025: " . Carbon::parse('2025-07-31')->format('l') . "\n";
echo "01/08/2025: " . Carbon::parse('2025-08-01')->format('l') . "\n";
