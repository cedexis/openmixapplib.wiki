# Setting Up - Linux

**Important** These instructions are now superceded by [Installing PHPUnit](https://github.com/cedexis/openmixapplib/wiki/Installing-PHPUnit).

***

These instructions are known to work in many cases, but other methods
that work as well.  Try Googling 'install phpunit <your Linux disto>' if
you encounter problems.

## Install PHP and PEAR

For most Linux distributions, your package management system probably contains
packages for both PHP 5 and PEAR.  A few examples follow.

### On Ubuntu

Execute:

    $ sudo apt-get install php5-cli php-pear php5-curl

### On Fedora

Execute:

    $ yum install php
    $ yum install php-pear*

## Install PHPUnit

At a command prompt, execute the following commands as the superuser.  For example,
on Ubuntu, you should preface each command with `sudo`.  On other systems,
you should execute **su** to become root before executing the listed commands.

    $ pear update-channels
    $ pear upgrade
    $ pear config-set auto_discover 1
    $ pear install pear.phpunit.de/PHPUnit

To test the installation, execute:

    $ phpunit --version

You should see output such as:

    joe@myworkstation:~$ phpunit --version
    PHPUnit 3.5.13 by Sebastian Bergmann.

This indicates that PHPUnit is installed and available for system-wide use.

