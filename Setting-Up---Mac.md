**Important** These instructions are now superceded by [Installing PHPUnit](https://github.com/cedexis/openmixapplib/wiki/Installing-PHPUnit).

***

# Setting Up - Mac OS X

These instructions are known to work on Snow Leopard and Lion.  There
may be other methods that work as well.  Trying Googling 'install phpunit mac os x'
if you encounter problems.

## Install PEAR

    $ curl http://pear.php.net/go-pear.phar -o go-pear.phar
    $ sudo php go-pear.phar
    
The PEAR installer will prompt you for several parameters.  You may
wish to change the "Installation base ($prefix)" parameter to
"/usr/local/pear".

## Update system path

Ensure that the `$PATH` variable exported in your Bash profile includes the path
to the PEAR installation directory.  For example, you might place the following
line at the bottom of ~/.bash_profile (or ~/.bashrc if ~/.bash_profile is
configured to import it).

    PATH="/usr/local/pear/bin:${PATH}"
    export PATH
    
## Update php.ini

Peform the following if your php.ini file doesn't already exist::

    $ sudo cp /etc/php.ini.default /etc/php.ini
    
Edit your /etc/php.ini file such that the `include_path` variable contains the
path to your PEAR installation:

    include_path = ".:/usr/local/pear/share/pear"

To verify that it works, simply enter the command `pear`. A long list of
commands should be shown:

    $ pear
    Commands:
    build                  Build an Extension From C Source
    bundle                 Unpacks a Pecl Package
    channel-add            Add a Channel
    <the list goes on...>

Update PEAR and other components to their latest versions::

    $ sudo pear update-channels
    $ sudo pear upgrade

## Install PHPUnit

At a command prompt, execute:

    $ sudo pear config-set auto_discover 1
    $ sudo pear install pear.phpunit.de/PHPUnit

This should download and install PHPUnit.

To test the installation, execute:

    $ phpunit --version

You should see output such as:

    $ phpunit --version
    PHPUnit 3.5.13 by Sebastian Bergmann.

This indicates that PHPUnit is installed and available for system-wide use.

