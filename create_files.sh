#!/bin/bash

# This script creates all the remaining PHP files for the project

# Create all necessary directories
mkdir -p src/{Controllers,Models,Repositories,Services,Validators,Database,Security,Helpers,Exceptions,Interfaces}
mkdir -p public/{assets/{css,js,images},uploads,api}
mkdir -p templates/{auth,tasks,layout,errors}
mkdir -p logs tests database

echo "All directories created successfully!"

