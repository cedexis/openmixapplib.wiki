# Writing Openmix Applications in PHP

## Introduction

This document describes the recommended method of developing custom Openmix
applications.

Since it is infeasible to reproduce the exact operating environment of Openmix
on a typical user's workstation, we simulate it using a unit-test framework
called [PHPUnit](https://github.com/sebastianbergmann/phpunit/).
This allows the developer to exercise every line of code
under just about any thinkable circumstance on their local workstation.
Otherwise, it would be necessary to upload the application to Cedexis' servers
after every slight change to see if it works.  This would be time-consuming and
frustrating, because it's not always easy to tell if code is behaving properly.
With test-driven development, the developer can be assured that the code works
exactly as intended.  Unit tests are written to guarantee it.

This documentation is intended to help developers understand how to leverage this
technique, with specific information on writing tests for applications using the
Openmix API.  Readers already familiar with test-driven development may be able
to skim large parts of this document, but certain sections should be useful to
anyone, such as
[Anatomy of an Openmix Application](#anatomy_of_an_openmix_application),
[Writing Unit Tests](#writing_unit_tests), and
[[Openmix API Reference|Openmix-API]].

We encourage you to look through the code and tests for the applications in the
library to see several examples of writing Openmix applications and unit tests
to exercise them. The two files `app/OpenmixApplication.php` and
`tests/OpenmixApplicationTests.php` are the files to pay attention to.

## Example Unit Tests

Each application in the library comes with a suite of unit tests written to
test the particular application. You can run these tests by navigating to
the `openmixapplib/<app_name>/tests/` directory at the command prompt and
running the command

    $ phpunit --verbose OpenmixApplicationTests.php

Note that the phpunit "verbose" command flag seems to be broken in version
3.5.7 (and possibly in version 3.5.6).  In versions up to 3.5.5, it displayed
output for each test case class on separate lines.  Now it just displays a dot
as each test is run, all on one line, as if the "verbose" flag weren't supplied
at all.

## A Mini Tutorial

### New Project Template

To make it easy to begin working on a new Openmix application, a basic template
is provided at `openmixapplib/template/`.  To start a new application, simply
copy the template directory to a location of your choice.  Once copied, rename
the new directory from "template" to something else, such as "My Openmix Project".
We'll assume this is the name of your application's project directory through
the remainder of this documentation.

Here are some of the important files and directories provided by the template:

api
    This directory contains PHP files representing the complete Openmix API.

app/OpenmixApplication.php
    This file contains your Openmix application code, encapsulated in the
    `OpenmixApplication` class.  You will extend this class to add functionality
    to your application.  To deploy your application, you will upload this
    file to our servers via the
    [Cedexis customer portal](https://portal.cedexis.com).

tests/OpenmixApplicationTests.php
    This file contains a basic PHPUnit test suite that you can extend to exercise
    the code in your application class.

### Execute Your Project's Test Suite

A basic test suite is provided in `tests/OpenmixApplicationTests.php`.  The version
provided with the template does little more than execute the two default methods
that come with your `OpenmixApplication` class.  These methods are completely
empty by default, so there's really nothing to test.  However, it shows how
you'll go about running the test suite as you go forward.

At a command prompt, navigate into the `My Openmix Project\\tests` directory and
execute:

    $ phpunit --verbose OpenmixApplicationTests.php

You should see output similar to the following::

    C:\Users\Joe\Documents\My Openmix Project\tests>phpunit --verbose OpenmixApplicationTests.php
    PHPUnit 3.5.13 by Sebastian Bergmann.
    
    ..
    
    Time: 0 seconds, Memory: 3.25Mb
    
    OK (2 tests, 4 assertions)

This shows that the basic plumbing is okay, i.e. PHPUnit is executed, the
OpenmixApplicationTests class is recognized and its two default test methods are
run successfully.

### <a id="anatomy_of_an_openmix_application" /> Anatomy of an Openmix Application

    Use your favorite text editor whenever directed to open a file below.

Now you're ready to extend the template project to create a real Openmix
application.  Start by opening `My Openmix Project/app/OpenmixApplication.php`.
Notice that the file defines one class, `OpenmixApplication`, which implements the
`Lifecycle` interface.  To see the definition of the `Lifecycle` interface, open
`My Openmix Project/api/Lifecycle.php`.  Note the two methods, `init` and `service`.
Your `OpenmixApplication` class provides implementations of these two methods
to create its functionality.  It may be useful to look at some of the
examples found in the SDK to see how it's done.

#### The `init` method

This method is used to declare the runtime *expectations* of the
application.  This includes:

 * The inputs that the application expects to use (e.g. Radar HTTP RTT data,
   Pulse Live data, various Ankeena stats, etc.)
 * The reason codes that the application expects to use.  A reason code is
   like a "tag" that can be assigned to a request, useful in reporting.
 * The various response options that the application may produce (CNAMEs).

The application object's `init` method is executed exactly once, immediately
following instantiation.

#### The service method

This method contains the application's per-request business logic.  It is called
whenever the application receives a request, and is expected to select a
response option.

In the event that no provider is selected, Openmix will deliver the
"fallback" CNAME that is configured when you upload or update the
application in the Cedexis portal. For more information on fallbacks, see
[["Fallbacks" in the overview|Your-First-Openmix-Application#Fallbacks]].

To ensure the most effective results and proper reporting, every execution
path within the application object's `service` method should result in the
selection of a provider.  The third argument to the service method (a
Utilities object) comes with a `selectRandom` method that can be useful as
a default, or you might wish to designate a default provider explicitly in
the code.

#### Reason Codes

A good way to facilitate useful reporting is to use reason codes.  Reason
codes explain *why* the application selected a certain CNAME.  To use
reason codes, the application object's `init` method must declare them via the
`Configuration` object argument's `declareReasonCode` method, and the `service`
method assigns them using the `Response` object argument's `setReasonCode` method.

Here's an example:

```php
private $reasons = array(
    'Successfully routed' => 'A',
    'Insufficient information' => 'B');

public function init($config)
{
    foreach ($this->reasons as $code)
    {
        $config->declareReasonCode($code);
    }
}

public function service($request, $response, $utilities)
{
    $answer = $this->route_request($request);
    if ($answer)
    {
        $response->setReasonCode($this->reasons['Successfully routed']);
        $response->selectProvider($answer);
        return;
    }
    
    $response->setReasonCode($this->reasons['Insufficient information']);
    $utilities->selectRandom();
}

/**
 * Call methods of $request
 * Try to derive an answer
 * Return null if no answer can be derived (data missing, programmer error, etc.)
 */
private function route_request($request) { ... }
```

### <a id="writing_unit_tests" /> Writing Unit Tests

Take a look at the simple unit test suite provided in
`My Openmix Project/tests/OpenmixApplicationTests.php`.
It contains two methods, `init` and `service`.  Although these share the same names
as the methods of your `OpenmixApplication` class, this is not an Openmix
application.  It doesn't implement the `Lifecycle` interface, and it isn't named
`OpenmixApplication`, as an Openmix application class must be.  Instead, it
extends `PHPUnit_Framework_TestCase`, which makes it a container for
PHPUnit tests.  Any method whose name begins "`test...`" or whose docblock
contains the `@test` tag will be executed as a test by PHPUnit.

In the `OpenmixApplicationTests` class, the `init` and `service` methods
serve to test their counterpart methods in the `OpenmixApplication` class.  You
can rename the `OpenmixApplicationTests` class methods if you prefer that they not
share names with the `OpenmixApplication` class methods.

The way to go about writing a unit test is to create mock objects and set
expectations on them.  When PHPUnit executes a test, if any expectations are not
met, it raises an exception.

To create a mock object, use `OpenmixApplicationTests`' `getMock` method:

```php
$this->getMock(<name of class to mock>);
```

For example, to mock the Configuration class object that's passed as the argument
to `Lifecycle::init`:

```php
$mockConfiguration = $this->getMock('Configuration');
```

Keep in mind that the definition of the class to be mocked must be available to
PHP when the test is run.  `My Openmix Project/tests/TestHelper.php`, referenced
at the top of `OpenmixApplicationTests.php`, makes sure that all of the necessary
API object definitions are available.

To specify an expectation on a mock object, a "fluent" syntax is used, as in the
following example::

```php
$mockConfiguration = $this->getMock('Configuration');
$mockConfiguration->expects($this->once())
    ->method('declareResponseOption')
    ->with('server0', 'server0.example.com');
```

This example shows the creation of a mock `Configuration` object with the
expectation that its `declareResponseOption` method is called exactly once with
the arguments: `server0` and `server0.example.com`.  The "with" portion is
optional, and may be omitted if the mocked method expects no arguments.

The fluent syntax also provides an optional "will" portion, allowing you to
specify a mocked method's return value:

```php
$mockRequest = $this->getMock('Request');
$mockRequest->expects($this->once())
    ->method('bgp')
    ->with(BgpProperties::NEXT_HOP)
    ->will($this->returnValue('123.12.12.255'));
```

In this way, you can specify values to be returned from mocked methods when the
test is run.  This is very powerful because it allows you to simulate almost
any runtime condition imaginable.

## Application Guidelines

### Avoid unnecessary looping

Even if performance isn't the main goal of your Openmix application, you'll
still want to be sure that it performs as well as possible.  One way is to
avoid unnecessary looping.  Consider the following app:

```php
<?php
class OpenmixApplication implements Lifecycle
{
    private $servers = array(
        'www-us1' => array('cname' => 'www-us1.example.com', 'country' => 'US'),
        'www-us2' => array('cname' => 'www-us2.example.com', 'country' => 'US'),
        'www-uk1' => array('cname' => 'www-uk1.example.com', 'country' => 'GB'),
        'www-uk2' => array('cname' => 'www-uk2.example.com', 'country' => 'GB'),
        'www-any1' => array('cname' => 'www-any1.example.com'),
        'www-any2' => array('cname' => 'www-any2.example.com'));
    
    public function init($config)
    {
        $config->declareInput(GeoProperties::COUNTRY);
        foreach ($this->servers as $alias => $cname)
        {
            $config->declareResponseOption($alias, $cname, 20);
        }
    }
    
    public function service($request,$response,$utilities)
    {
        // Gather candidate servers for the request country
        $country = $request->geo(GeoProperties::COUNTRY);
        $candidates = array();
        foreach ($this->servers as $alias => $data)
        {
            if (array_key_exists('country', $data) && ($country == $data['country']))
            {
                array_push($candidates, $alias);
            }
        }
        
        if (0 == count($candidates))
        {
            // No servers for the request country - use the non-country-specific servers
            foreach ($this->servers as $alias => $data)
            {
                if (!array_key_exists('country', $data))
                {
                    array_push($candidates, $alias);
                }
            }
        }
        
        // Do something with $candidates ...
    }
}
?>
```

The application filters out a subset of servers based on the country of the
current request.  It does so by looping through the registered servers and
checking each to see if its country matches that of the request.  If no servers
matched, it loops through the registered servers again to obtain the subset of
servers without a designated country.

While there's nothing wrong with this application's logic, it does pay a small
performance penalty on every single DNS request.  To eliminate this penalty, we
can rearrange the app so that it creates a mapping array upon initialization.
Then, during each DNS request, a quick lookup suffices to obtain the subset of
candidate servers.

```php
<?php
class OpenmixApplication implements Lifecycle
{
    private $servers = array(
        'www-us1' => array('cname' => 'www-us1.example.com', 'country' => 'US'),
        'www-us2' => array('cname' => 'www-us2.example.com', 'country' => 'US'),
        'www-uk1' => array('cname' => 'www-uk1.example.com', 'country' => 'GB'),
        'www-uk2' => array('cname' => 'www-uk2.example.com', 'country' => 'GB'),
        'www-any1' => array('cname' => 'www-any1.example.com'),
        'www-any2' => array('cname' => 'www-any2.example.com'));
    
    private $countryServers = array();
    
    private $anyCountryServers = array();
    
    public function init($config)
    {
        $config->declareInput(GeoProperties::COUNTRY);
        foreach ($this->servers as $alias => $cname)
        {
            $config->declareResponseOption($alias, $cname, 20);
        }
        
        // Populate $this->countryServers and $this->anyCountryServers
        foreach ($this->servers as $alias => $data)
        {
            if (array_key_exists('country', $data))
            {
                $country = $data['country'];
                if (!array_key_exists($country, $this->countryServers))
                {
                    $this->countryServers[$country] = array();
                }
                array_push($this->countryServers[$country], $alias);
            }
            else
            {
                array_push($this->anyCountryServers, $alias);
            }
        }
    }
    
    public function service($request,$response,$utilities)
    {
        // Gather candidate servers for the request country
        $country = $request->geo(GeoProperties::COUNTRY);
        $candidates = array_key_exists($country, $this->countryServers) ?
            $this->countryServers[$country] : $this->anyCountryServers;
        
        // Do something with $candidates ...
    }
}
?>
```

This version of the app performs better during each request.  It is also just as
maintainable as the previous version, as you still only need to update the
private `$servers` member in order to add, remove or change servers.

## Application Deployment

Here are the basic steps to deploy an Openmix app:

1. Upload the app using the Portal.
2. Obtain the app address from the Portal.  This is the portion of the app ID
   to the right of "\*.".  For example, if the Portal says the app ID is
   \*.2-01-29a4-0001.cdx.cedexis.net, then its address is
   2-01-29a4-0001.cdx.cedexis.net.
3. Create CNAME records, directing requests for one or more of your subdomains
   to the app address.  Optionally, you can supply an additional marker to the
   beginning of the app address.  This is called "hostname", for historical
   reasons.  For example, you could create the following CNAME records::
   
        www         IN  CNAME  www.2-01-29a4-0001.cdx.cedexis.net
        video       IN  CNAME  video.2-01-29a4-0001.cdx.cedexis.net
        downloads   IN  CNAME  downloads.2-01-29a4-0001.cdx.cedexis.net
        
   You can then use this hostname marker in the application logic:
   ```php
    class OpenmixApplication implements Lifecycle
    {
        private $servers = array(
            'www' => array(
                'www1' => 'www1.example.com',
                'www2' => 'www2.example.com',
                'www3' => 'www3.example.com'
            ),
            'video' => array(
                'video1' => 'video1.example.com',
                'video2' => 'video2.example.com',
                'video3' => 'video3.example.com'
            ),
            'downloads' => array(
                'downloads1' => 'downloads1.example.com',
                'downloads2' => 'downloads2.example.com',
                'downloads3' => 'downloads3.example.com'
            )
        );
        
        public function init($config)
        {
            // ...
        }

        public function service($request,$response,$utilities)
        {
            $hostname = $request->request(RequestProperties::HOSTNAME);
            $candidates = $this->servers[$hostname];
            
            // Select somehow from $candidates
        }
    }
    ```
