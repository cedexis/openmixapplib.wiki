# Setting Up - Windows

## Install PHP

You may already have PHP installed, in which case you can disregard this step.
However, PHP version >= 5.3.3 is recommended.  You should upgrade your
installation of PHP if possible.

Download and install the latest version of PHP from
http://windows.php.net/download/.  In most cases, and for both x86 and x64
platforms, the "VC9 x86 Non Threadsafe" version should work.  The "Installer"
option is recommended.

For a basic installation of PHP, where all you need is the command line
interface to develop Openmix applications, choose "Do not setup a web server"
at the *Web Server Setup* dialog.

On the *Choose Items to Install* dialog, enable *Extras\\PEAR Install*
by selecting "Will be installed on local hard drive" for that option.  This
doesn't fully install PEAR, but places a batch file in the PHP installation
directory that you will use to install it later.

Note: If you already have PHP installed, but not PEAR, you can use the Windows
Add/Remove programs wizard "Change" feature to enable the
*Extras\\PEAR Install* option.

## Install PEAR

As *Administrator*, open a command prompt and navigate to C:\\Program Files\\PHP
(the default installation directory for PHP on Windows).  Execute

    $ go-pear.bat
    
When asked "Are you installing a system-wide PEAR or a local copy? (system|local)
[system] :", press *Enter* to accept a system-wide installation.

When presented with a numbered list of configuration options, the default value
for option 12 (Path to CLI php.exe) is likely ".".  Change this to the PHP
installation folder.  Type "12" and press *Enter*.  A file browswer dialog
opens.  Navigate to and select the PHP installation folder (this is
C:\\Program Files\\PHP in most cases).

When asked "Would you like to alter php.ini <C:\\Program Files\\PHP\\php.ini>? [Y/n] :",
answer "Y".

At the end of the process, you'll see a message about environment variables that
should be created, and that the Windows Registry file
c:\\Program Files\\PHP\\PEAR_ENV.reg has been provided to create these for the
current user.  Navigate to this file in Windows Explorer and double-click on it.
Accept any warnings issued by Windows to allow the script to update the
registry.

The version of PEAR that comes with PHP may not always be the latest.  To see if
upgrades are available, execute::

    $ pear list-upgrades

If any upgradable components are shown, execute

    $ pear upgrade

This should download and install the latest core components.

In some cases, "pear upgrade" will leave one or more components unmodified when
their upgrade requires other components to be upgraded first.  Execute
"pear list-upgrades" again to see if any available upgrades remain.  If so, it
is likely because they are held back pending a prerequisite's upgrade,
which should have taken place when you previously executed "pear upgrade".
Executing "pear upgrade" again should finish upgrading the remaining components.
Repeat the cycle of "pear list-upgrades" and "pear upgrade" until PEAR reports
no further upgrades available.

## Install PHPUnit

The following instructions are taken from the
[PHPUnit online documentation](http://www.phpunit.de/manual/current/en/installation.html).

As *Administrator*, open a command prompt.  You may already have one open after
completing the previous section.  Execute the following commands::

    $ pear config-set auto_discover 1
    $ pear install pear.phpunit.de/PHPUnit

This should download and install PHPUnit.

Since you no longer need to execute commands as *Administrator*, close the
command prompt by typing "exit" and pressing *Enter*.

To test the installation, open another command prompt.  Execute::

    $ phpunit --version

You should see output such as::

    C:\Users\Joe>phpunit --version
    PHPUnit 3.5.13 by Sebastian Bergmann.

This indicates that PHPUnit is installed and available for system-wide use.