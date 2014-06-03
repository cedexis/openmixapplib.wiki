# Introduction

The last few versions of PHPUnit have started displaying this warning:

    $ phpunit --version
    PHPUnit 4.0.17 by Sebastian Bergmann.
 
    You have installed PHPUnit via PEAR. This installation method is no longer
    supported and http://pear.phpunit.de/ will be shut down no later than
    December, 31 2014.
 
    Please read http://phpunit.de/manual/current/en/installation.html and
    learn how to use PHPUnit from a PHAR or install it via Composer.

I figured it was time to go ahead and get with the program, so here's how to update to the latest PHPUnit using the new install method.  I'm going to do a global installation because I like to have the phpunit command available wherever I am.

## Get rid of any existing PHPUnit install

First, list the packages we want to uninstall cleanly via pear:

    $ pear list -c pear.phpunit.de
 
    Installed packages, channel pear.phpunit.de:
    ============================================
    Package            Version State
    File_Iterator      1.3.4   stable
    PHPUnit            4.0.17  stable
    PHPUnit_MockObject 1.2.3   stable
    PHP_CodeCoverage   1.2.17  stable
    PHP_Timer          1.0.5   stable
    PHP_TokenStream    1.2.2   stable
    Text_Template      1.2.0   stable

Now delete them all:

    $ sudo pear uninstall pear.phpunit.de/PHPUnit
    uninstall ok: channel://pear.phpunit.de/PHPUnit-4.0.17
    $ sudo pear uninstall pear.phpunit.de/PHPUnit_MockObject
    uninstall ok: channel://pear.phpunit.de/PHPUnit_MockObject-1.2.3
    $ sudo pear uninstall pear.phpunit.de/PHP_CodeCoverage
    uninstall ok: channel://pear.phpunit.de/PHP_CodeCoverage-1.2.17
    $ sudo pear uninstall pear.phpunit.de/File_Iterator
    uninstall ok: channel://pear.phpunit.de/File_Iterator-1.3.4
    $ sudo pear uninstall pear.phpunit.de/PHP_Timer
    uninstall ok: channel://pear.phpunit.de/PHP_Timer-1.0.5
    $ sudo pear uninstall pear.phpunit.de/PHP_TokenStream
    uninstall ok: channel://pear.phpunit.de/PHP_TokenStream-1.2.2
    $ sudo pear uninstall pear.phpunit.de/Text_Template
    uninstall ok: channel://pear.phpunit.de/Text_Template-1.2.0

    # Make sure they're all gone
    $ pear list -c pear.phpunit.de
    (no packages installed from channel pear.phpunit.de)
 
    # Unregister the channel
    $ sudo pear channel-delete pear.phpunit.de
    Channel "pear.phpunit.de" deleted

## Install Composer

This is how I installed it on my system.  I have a ~/bin directory, which is included in my system search path when I login.  That's where I place the composer.phar file in the steps below:

    # Download to temporary directory
    $ cd tmp
    $ curl -sS https://getcomposer.org/installer | php
    #!/usr/bin/env php
    All settings correct for using Composer
    Downloading...
 
    Composer successfully installed to: /private/tmp/composer.phar
    Use it: php composer.phar
 
    # Move to your local bin directory
    $ cp composer.phar ~/bin/

## Install PHPUnit Globally

This will install the phpunit executable to your ~/.composer/vendor/bin directory.  Make sure this directory is included in your system search path.

    $ php ~/bin/composer.phar global require "phpunit/phpunit=4.1.*"
    Changed current directory to /Users/jacob/.composer
    ./composer.json has been updated
    Loading composer repositories with package information
    Updating dependencies (including require-dev)
      - Installing sebastian/version (1.0.3)
        Downloading: 100%        
      - Installing sebastian/exporter (1.0.1)
        Downloading: 100%        
      - Installing sebastian/environment (1.0.0)
        Downloading: 100%        
      - Installing sebastian/diff (1.1.0)
        Downloading: 100%        
      - Installing sebastian/comparator (1.0.0)
        Downloading: 100%        
      - Installing symfony/yaml (v2.4.4)
        Downloading: 100%        
      - Installing phpunit/php-text-template (1.2.0)
        Downloading: 100%        
      - Installing phpunit/phpunit-mock-objects (2.1.0)
        Downloading: 100%        
      - Installing phpunit/php-timer (1.0.5)
        Downloading: 100%        
      - Installing phpunit/php-token-stream (1.2.2)
        Downloading: 100%        
      - Installing phpunit/php-file-iterator (1.3.4)
        Downloading: 100%        
      - Installing phpunit/php-code-coverage (2.0.6)
        Downloading: 100%        
      - Installing phpunit/phpunit (4.1.0)
        Downloading: 100%        
    phpunit/php-code-coverage suggests installing ext-xdebug (>=2.2.1)
    phpunit/phpunit suggests installing phpunit/php-invoker (~1.1)
    Writing lock file
    Generating autoload files

    # Verify the new version is installed
    $ phpunit --version
    PHPUnit 4.1.0 by Sebastian Bergmann.