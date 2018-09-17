# What is it

This Virtual Machine was created in 17-Jul-2018 with Ubuntu Server 18 and YouPHPTube ver 5.8

It has the Streamer, Encoder and Livestream (NGINX) Ready

Download it here https://youphptube.com/YouPHPTube_VirtualBox_Ubuntu18.zip

# Instructions

## Start The VM

Unzip the file and add it on your Oracle VirtualBox: From the VirtualBox Manager window, Machine->Add...

When you load the VM, you will have an IP assigned to your VM. You will probably need to configure your network interface before start it.

## Configure your YouPHPTube

To change the current configuration IP to the new one you will need to go to the terminal and go to the directory …

`cd /var/www/html/YouPHPTube/install` then type `sudo php updateStreamerURL.php`

you will be requested to enter with your new streamer address ie: http://192.168.1.20

press enter and that is it


## Access the YouPHPTube

You will be able to access your YouPHPTube on the same address that you changed above http://192.168.1.20, and your encoder you will find on http://192.168.1.20/Encoder

## Passwords

### Ubuntu

user: youphptube

pass: 123

### YouPHPTube

user: admin

pass: 123

### MySQL

user: youphptube

pass: youphptube