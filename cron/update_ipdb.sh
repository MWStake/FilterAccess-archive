# Get IP address database and dig the CZ/SK addresses out
# @ingroup Extensions
# @author Josef Martiňák
# @license MIT
# @file

# IPV4

curl -o /usr/local/www/nginx/wiki/extensions/FilterAccess/data/ipdb.zip 'https://download.maxmind.com/app/geoip_download?edition_id=GeoLite2-Country-CSV&license_key=M9XlAuy7QHaOYQtt&suffix=zip'
unzip -o /usr/local/www/nginx/wiki/extensions/FilterAccess/data/ipdb.zip

# Clean it
rm /usr/local/www/nginx/wiki/extensions/FilterAccess/data/*.txt
rm /usr/local/www/nginx/wiki/extensions/FilterAccess/data/*.zip
