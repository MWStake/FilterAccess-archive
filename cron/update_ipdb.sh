# Get IP address database and dig the CZ/SK addresses out
# @ingroup Extensions
# @author Josef Martiňák
# @license MIT
# @file

# IPV4
curl -o /usr/local/www/apache24/data/wiki/extensions/FilterAccess/data/IpToCountry.csv.gz "http://software77.net/geo-ip/?DL=1"
gunzip -f /usr/local/www/apache24/data/wiki/extensions/FilterAccess/data/IpToCountry.csv.gz
# IPV6
curl -o /usr/local/www/apache24/data/wiki/extensions/FilterAccess/data/IpToCountry.6R.csv.gz "http://software77.net/geo-ip/?DL=7"
gunzip -f /usr/local/www/apache24/data/wiki/extensions/FilterAccess/data/IpToCountry.6R.csv.gz
# LIST OF CODES
curl -o /usr/local/www/apache24/data/wiki/extensions/FilterAccess/data/country-codes.txt "http://software77.net/geo-ip/?DL=6"
# Prepare CZ/SK data
php /usr/local/www/apache24/data/wiki/extensions/FilterAccess/cron/create_ws_data.php
