
# AWS Reels Gallery ❤️

An Instagram-style Reels Gallery built using AWS services and PHP.

## Project Overview

This project allows users to upload photos and videos and display them in a reels gallery.

## Technologies Used

- AWS EC2
- AWS S3
- AWS RDS (MySQL)
- AWS CloudFront
- Nginx
- PHP
- HTML
- CSS
- JavaScript

## Project Features

- Upload photos and videos
- Enter username and caption
- Store media files in Amazon S3
- Store reel information in Amazon RDS
- Display uploaded reels dynamically
- Responsive website design

## Project Structure

```text
AWS-Reels-Project/
│
├── reels.html
├── upload.php
├── getreels.php
└── README.md
```

## AWS Architecture

1. EC2 hosts the website using Nginx and PHP.
2. S3 stores uploaded photos and videos.
3. RDS MySQL stores reel information.
4. CloudFront can deliver media through a CDN.

## Database

Database name: `insta`

Table name: `reels`

Columns:
- id
- name
- caption
- s3url
- cfurl
- created_at

## Security

- AWS IAM Role for EC2 access to S3.
- Database credentials configured through environment variables.
- Avoid storing AWS credentials in source code.

## Author

Nikita Sonawane
