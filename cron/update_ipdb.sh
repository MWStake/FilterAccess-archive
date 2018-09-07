# Get IP address database and dig the CZ/SK addresses out
# @ingroup Extensions
# @author Josef Martiňák
# @license MIT
# @file

# IPV4
wget software77.net/geo-ip/?DL=1 -O /var/www/wiki/extensions/FilterAccess/data/IpToCountry.csv.gz
gunzip -f /var/www/wiki/extensions/FilterAccess/data/IpToCountry.csv.gz
# IPV6
wget software77.net/geo-ip/?DL=7 -O /var/www/wiki/extensions/FilterAccess/data/IpToCountry.6R.csv.gz
gunzip -f /var/www/wiki/extensions/FilterAccess/data/IpToCountry.6R.csv.gz
# LIST OF CODES
wget software77.net/geo-ip/?DL=6 -O /var/www/wiki/extensions/FilterAccess/data/country-codes.txt

# Prepare CZ/SK data
php /var/www/wiki/extensions/FilterAccess/cron/create_ws_data.php

