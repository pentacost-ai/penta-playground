__init__ = True
# ========== SETUP ENVIRONMENT ==========
# Step 1 - Import necessary modules and set up paths
#  - this includes adding the 'scraping' directory to the system path for easy module access
# =======================================

    

"""Bootstrap script to set up the environment for web scraping tasks."""


import os, sys
sys.path.append(os.path.join(os.path.dirname(__file__), 'scraping'))


# Additional setup steps can be added here if necessary
# For example, initializing logging, loading configuration files, etc.


# End of bootstrap.py

# , then in scraping/wip/__init__.py

# __init__.py
__init__ = True

## this is where we import data from scrapers, so we have to get from various data points 
# (ie: HTML from their website, a keyword search for "churches near me",, and a google search. when scraping the sites, we need to save the metadata in a 
# # convenient structure (usually just a csv file or txt,
# if you know it has headers already, then that's a bonus. 
# pandas  and the csv  module will help us quicky append to file names , etc . ill help us organize our data frame


# 
# first church to scrape

import csv
import re
import bs4
import urllib3
import requests
import string
import timeit
import logging

def scrape_church():
    pass
r = requests.Session()
church_url = 'https://ufvweb-new.unityoffoxvalley.org'



