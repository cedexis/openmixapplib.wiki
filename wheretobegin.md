# Overview

This page describes a really quick and easy way to create a working application
by building on the examples in this library. Although this is meant as a basic
walkthrough, some experience with PHP or a similar language will be useful.

If you're looking for an in-depth look at writing Openmix applications from
scratch, check out [Writing Openmix Applications|writingapplications].

## Before Getting Started

Before anything else make sure that your system has everything needed for
Openmix application development. You'll install the [PHP](http://www.php.net/)
interpreter and [PHPUnit](https://github.com/sebastianbergmann/phpunit/) which
will let you test your Openmix application on your local computer. This
provides valuable feedback during development and helps to ensure that your
application behaves exactly as you expect.

To install PHPUnit and its prerequesites, check the page describing how to set
things up on your system:

* [Windows setup|windows]
* [Mac OS X setup|mac]
* [Linux setup|linux]

## Getting Started

With PHPUnit successfully installed,
[download the Openmix application library](https://github.com/cedexis/openmixapplib/zipball/master)
and unzip this file to your local drive. You'll see directories for each of the
applications in the Openmix Application Library.

We'll be exploring the basic performance and availability application for the
rest of this tutorial. The two files we'll be looking at are: 

* **perf-and-availability/app/OpenmixApplication.php** - the Openmix application
* **perf-and-availability/tests/OpenmixApplicationTests.php** - the unit tests for
  the application

Open a command window (cmd.exe or PowerShell, on Windows) and navigate to the
tests directory.  Since you've already installed PHPUnit, you can run the test
code now.  Here's the command to run the tests, followed by typical output::

    $ phpunit OpenmixApplicationTests.php 
    PHPUnit 3.6.7 by Sebastian Bergmann.
    
    ..
    Test: 0
    
    Test: 1
    
    Test: 2
    
    Test: 3
    
    Test: 4
    
    Test: 5
    
    
    Time: 1 second, Memory: 5.50Mb
    
    OK (2 tests, 13 assertions)

Notice in the output the lines saying "Test: 0", "Test: 1", and so forth.  This
is text being printed out by the unit test code in
OpenmixApplicationTests.php, line 102.  Have a look.  Many developers find it
useful to include such print statements, not only in the unit test code, but
also in their Openmix app, to help in debugging.  If you put print or echo
statements in production code, just be sure to comment them out before
uploading your app to our servers.

But what is an Openmix app?  Let's look at
perf-and-availability/app/OpenmixApplication.php from top to bottom.

First notice the OpenmixApplication class declaration.  It encapsulates all of
the app's business logic.  It implements the Lifecycle interface, which if you
peek at api/Lifecycle.php, means that it must provide concrete definitions for
two methods: init and service.

The init method is called exactly once, when the app is first initialized.  Here,
the app must declare what input data it expects to use, and what response
options and reason codes are available.

The service method is called once for every DNS request.  It draws data from the
API, makes a decision about what provider to select, and optionally specifies a
reason code, which is metadata describing why the decision was made.

```php
public $servers = array(
    'origin' => 'origin.customer.net',
    'thiscdn' => 'www.customer.net.thiscdn.net');

private $reasons = array(
    'Best performing server selected' => 'A',
    'Data problem' => 'B',
    'All servers eliminated' => 'C');

private $ttl = 20;

private $availabilityThreshold = 90;
```

Lines 9 and 13, define a couple of private data members of the OpenmixApplication
class, `$servers` and `$reasons`.  These are PHP arrays containing the available
providers and selection reasons, respectively.  $servers maps provider alias
to a CNAME.  `$reasons` maps user-friendly descriptions to letters.  We do it this
way and not the other way around so that the user-friendly description can be
used in the service method, causing the code to be self-documenting.  Both of
these arrays being member variables of the `OpenmixApplication` class, they are
referred to as `$this->servers` and `$this->reasons` in class methods.

Lines 18 and 20 define two more member variables, `$ttl` and `$availabilityThreshold`.
`$ttl` is the default TTL value that will be used.  `$availabilityThreshold` is the
percentage availabability below which a provider is not considered a candidate for
selection.

The `init` method begins at line 25.  In accordance with the `Lifecycle` interface,
it accepts one argument, which is expected to implement the `Configuration`
interface defined in api/Configuration.php.  The `init` method starts by declaring
two data inputs, round-trip time (RTT) and availability, with this pair of
statements

```php
$config->declareInput(
    RadarProbeTypes::HTTP_RTT,
    implode(',', array_keys($this->servers)));

$config->declareInput(
    RadarProbeTypes::AVAILABILITY,
    implode(',', array_keys($this->servers)));
```

The second argument to `declareInput` is a comma-separated list of provider
aliases.  This example shows a quick, often-used way of producing this.

    Round trip time and availability are examples of Radar probe types,
    the full list of which can be seen in api/RadarProbeTypes.php.

On lines 35-38 in the `init` method, the app declares the response options, i.e.
what providers should be available for selection during a DNS request, by
looping over the $servers array defined earlier

```php
foreach ($this->servers as $alias => $cname)
{
    $config->declareResponseOption($alias, $cname, $this->ttl);
}
```

Similarly, on lines 40-43, the app declares the reason codes that it expects
to use when making selections, looping over the $reasons array defined
earlier

```php
foreach ($this->reasons as $code)
{
    $config->declareReasonCode($code);
}
```

That's it for the `init` method.  Next is defined the `service` method.  This is
the real workhorse of an Openmix app, since it gets called for each and every
DNS request that Openmix services.  Therefore, it should be written to perform
as well as possible.

The service method takes 3 arguments:

- `$request`, a `Request` object (see api/Request.php)
- `$response`, a `Response` object (see api/Response.php)
- `$utilities`, a `Utilities` object (see api/Utilities.php)

The first thing the `service` method does is obtain the round-trip time by calling

```php
$rtt = $request->radar(RadarProbeTypes::HTTP_RTT);
```
    
Now the `$rtt` variable contains an array of average RTT values for the user's
network, keyed by provider alias.  It might look something like this

```php
Array
(
    [origin] => 208
    [thiscdn] => 299
)
```

Next the app demonstrates a bit of *defensive code*::

```php
if (is_array($rtt)) {
    ...
}
else
{
    $response->setReasonCode($this->reasons['Data problem']);
}
$utilities->selectRandom();
```

This provides a quick sanity check to determine if the previous call really
returned an array.  If not, the app immediately defaults to random selection,
and indicates with the selection of code 'B' that it encountered a data
problem.

**Question:** How do we know it selected code 'B' with the code on line 78?

**Answer:** It's what's specified in the `$reasons` array at key `Data
problem`.

Let's look at the code starting at line 55.  This is a bit more defensive code.
Here we're being paranoid that `$rtt` might contain data for providers that are not
in the `$servers` array, so we filter out any that aren't.

So...

```php
Array
(
    [origin] => 208
    [blah] => 123
    [thiscdn] => 299
)
```

would become...

```php
Array
(
    [origin] => 208
    [thiscdn] => 299
)
```
    
This is important because attempting to select the 'blah' provider would be an
error, triggering a fallback (see [Fallbacks](#Fallbacks).  Now the `$candidates`
variable contains the round-trip time data to be used going forward.

Another bit of defensive code appears beginning at line 56::

```php
    if (0 < count($candidates))
    {
        ...
    }
    else
    {
        $response->setReasonCode($this->reasons['Data problem']);
    }
else
{
    ...
}
$utilities->selectRandom();
```

This is saying that if `$candidates` is now empty, it means there was no
round-trip time data for the expected providers returned.  Default to random
selection.

The next step is to sort the $candidates array in ascending order by
round-trip time

```php
asort($candidates);
```

```php
Array
(
    [origin] => 300
    [thiscdn] => 200
)
```
    
would become...

```php 
Array
(
    [thiscdn] => 200
    [origin] => 300
)
```

On line 61, we obtain the availability data similar to how we obtained the
round-trip time data earlier

```php
$avail = $request->radar(RadarProbeTypes::AVAILABILITY);
```
    
Then we loop through the sorted $candidates array until we find a provider
that's not below the availability threshold.  If we find one, we select it and
a reason code, and stop.

```php
foreach (array_keys($candidates) as $alias)
{
    if ($avail[$alias] >= $this->availabilityThreshold)
    {
        $response->selectProvider($alias);
        $response->setReasonCode($this->reasons['Best performing provider selected']);
        return;
    }
}
```
    
If the loop terminates on its own, without a provider being selected, then we
just select the most available provider.  We start by sorting the `$avail` array
in descending order by availability score.

```php
arsort($avail);
```

Then we simply select the first provider in the sorted array.

```php
$response->selectProvider(key($avail));
```

Lastly, we choose a reason code, and stop.

```php  
$response->setReasonCode($this->reasons['All providers eliminated']);
return;
```

That's the basic "Performance with Availability Threshold" app, the basis for
many real-world customer apps.

## Unit Testing

Now have a look at
[perf-with-availability/tests/OpenmixApplicationTests.php](https://github.com/cedexis/openmixapplib/blob/master/perf-and-availability/tests/OpenmixApplicationTests.php).
Although we can't really describe PHPUnit in great depth within the scope of
this document, we will do a walkthrough of this file and describe what it's
doing when you run PHPUnit against it.

Line 3 imports tests/TestHelper.php, which sets up the environment for running
the tests with PHPUnit, setting environment variables and further importing
the files that define the Openmix API.

Line 4 imports the Openmix app.

```php
require_once 'TestHelper.php';
require_once(APP_DIR . '/PerformancesAndAvailabilityThreshold.php');
```

Notice the `OpenmixApplicationTests` class declaration beginning on line 6.  Unlike the
`OpenmixApplication` class, it can be named anything you want, but it must extend
the `PHPUnit_Framework_TestCase` class.  This parent class provides a variety of
methods that we'll use inside test methods.

```php
class OpenmixApplicationTests  extends PHPUnit_Framework_TestCase
{
    ...
```

The `OpenmixApplicationTests` class contains two methods: `init` and `service`.
Although these happen to mirror the method names used in the `OpenmixApplication` class,
there is no requirement that they do so.  In fact, there are no requirements about
the names and number of test methods.  You could define 10 different test
methods each testing something different, or one big test method to test
everything.  You could even break the test code into multiple classes and files,
although we won't cover doing that here.  How you organize the test code is
entirely up to you. But for simplicity's sake, many test suites do typlically
mirror the Openmix application class under test (or at least start out that way),
as the Performance and Availability example does.

One thing to note is that each test method is adorned with the following
[docblock](http://en.wikipedia.org/wiki/PHPDoc#DocBlock_Description_Details)
comment

```php
    /**
     * @test
     */
    function init() { ... }
```

The `@test` tag marks the subsequent method as a test, each of which PHPUnit will
execute when run against the file.


**Warning** Since there are methods named init and service in both
the `OpenmixApplication` and `OpenmixApplicationTests` classes, we have to be
clear in this document which one we're talking about at all times.  We'll
preface each with the class name like this:

* `OpenmixApplication::init`
* `OpenmixApplicationTests::init`
* `OpenmixApplication::service`
* `OpenmixApplicationTests::service`

The `init` test method is designed to test the `OpenmixApplication::init` method.
It asserts that proper methods are called on the `$config` object that gets passed
in.  Line 14 defines a `$providers` array.  Line 18 defines a `$reasons` array.
Line 20 defines a `$config` mock object.  A mock object is a "stand-in" for some
object that will be exercised in the production code.  We can set "expectations"
on which of its methods are called and the return values from those calls.

    When PHPUnit executes a test method, it watches the calls made on any mock
    objects that you create.  If any expected calls are not made, aren't made in
    the expected order, or without the expected arguments, PHPUnit displays an
    error in the test output.

Lines 24-26 create an expectation that the `declareInput` method will be called on
the `$config` object with the Radar round-trip time probe type and the comma-separated
list of provider aliases.  In other words...

```php
$config->expects($this->at($callIndex++))
    ->method('declareInput')
    ->with(RadarProbeTypes::HTTP_RTT, 'origin,thiscdn');
```

...in `OpenmixApplicationTests::init` asserts that the **first** call made on
`$config` in `OpenmixApplication::init` is...

```php
$config->declareInput(
    RadarProbeTypes::HTTP_RTT,
    implode(',', array_keys($this->providers)));
```

Similarly, lines 28-30 assert that the **second** call made on `$config` is

```php
$config->declareInput(
    RadarProbeTypes::AVAILABILITY,
    implode(',', array_keys($this->providers)));
```

Lines 32-37 loop over the `$providers` array and create expectations that the
**third** and **fourth** calls made on `$config` are

```php
$config->declareResponseOption('origin', 'origin.customer.net', 20);
$config->declareResponseOption('thiscdn', 'www.customer.net.thiscdn.net', 20);
```

Lines 39-44 loop over the `$reasons` array and create expectations that the last
three calls made on `$config` are

```php
$config->declareReasonCode('A');
$config->declareReasonCode('B');
$config->declareReasonCode('C');
```
    
Lastly, lines 46 and 47 create an `OpenmixApplication` object and call it's `init`
method, passing it our mock `Configuration` object, `$config`.

```php
$app = new OpenmixApplication();
$app->init($config);
```

The `OpenmixApplicationTests::service` definition begins on line 53.

Lines 55-114 define a `$testData` array, each element of which is another array
containing the parameters for a specific set of runtime conditions and expected
results. Here's an example of one

```php
//both are above avail threshold and origin is fastest
array(
    'rtt' => array('origin' => 201, 'thiscdn' => 202),
    'avail' => array('origin' => 100, 'thiscdn' => 100),
    'expectedAlias' => 'origin',
    'expectedReasonCode' => 'A'
),
```

We'll see how these are used later, but you can see the following data provided:
round-trip time, availability scores, the expected provider alias, and the
expected reason code.

Beginning on line 117, we loop over the `$testData` array

```php
foreach ($testData as $i)
{
    ...
```

Each iteration sets up and performs the test described in the array `$i`.

Line 119 is a print statement that displays the number of the current test iteration.

Lines 121-123 create `Request`, `Response` and `Utilities` mock objects.

Lines 127-133 conditionally creates the expectation that...

```php
$request->radar(RadarProbeTypes::HTTP_RTT);
```
    
...is called **first**.

Lines 136-142 conditionally creates the expectation that...

```php
array_intersect_key($rtt, $this->providers);
```
    
...is called next.

Lines 144-160 set up expectations that either:

```php   
$response->selectProvider($alias);
```
       
...is called next, and
    
```php
$utilities->selectRandom();
```        

...is never called.

**or**

```php    
$utilities->selectRandom();
```

...is called next, and `selectProvider` is never called.
    
Lines 162-164 simply sets the expectation that `$response->setReasonCode` is called
last with the expected reason code.

Lines 166 and 167 create an `OpenmixApplication` object and call its service method,
passing the mock `Request`, `Response` and `Utilities` objects configured earlier in
the iteration.

Line 168 calls `PHPUnit_Framework_TestCase::verifyMockObjects`, which performs
all the checks on the current iteration's expectations and stops the test
if it encounters any errors.

## Going Further

To demonstrate using the unit tests to develop code, let's follow a simple example:
changing a provider CNAME.  The application currently uses a provider with the alias
**thiscdn**, which maps to the CNAME **www.customer.net.thiscdn.net**.  We want
to change this CNAME to **www2.customer.net.thiscdn.net**.

Rather than diving into the production code, let's first modify the test code with
the new expectation.

Change lines 14-16 from

```php
$providers = array(
    'origin' => 'origin.customer.net',
    'thiscdn' => 'www.customer.net.thiscdn.net');
```

to

```php
$providers = array(
    'origin' => 'origin.customer.net',
    'thiscdn' => 'www2.customer.net.thiscdn.net');
```

Running PHPUnit now produces the following result

    $ phpunit --verbose OpenmixApplicationTests.php 
    PHPUnit 3.6.7 by Sebastian Bergmann.
    
    F.
    <stuff omitted>
    
    Time: 0 seconds, Memory: 5.75Mb
    
    There was 1 failure:
    
    1) OpenmixApplicationTests::init
    Expectation failed for method name is equal to <string:declareResponseOption> when invoked at sequence index 3
    Parameter 1 for invocation Configuration::declareResponseOption('thiscdn', 'www.customer.net.thiscdn.net', 20) does not match expected value.
    Failed asserting that two strings are equal.
    --- Expected
    +++ Actual
    @@ @@
    -'www2.customer.net.thiscdn.net'
    +'www.customer.net.thiscdn.net'
    
    /Users/jacob/Documents/temp/openmixapplib/perf-and-availability/app/OpenmixApplication.php:37
    /Users/jacob/Documents/temp/openmixapplib/perf-and-availability/tests/OpenmixApplicationTests.php:47
 
    FAILURES!
    Tests: 2, Assertions: 27, Failures: 1.

Since we haven't updated the production code with the new CNAME yet, this is
exactly what we expect to see.  It's saying it was expecting the **fourth**
call on $config in `OpenmixApplication::init` to be...

```php
$config->declareResponseOption('thiscdn', 'www2.customer.net.thiscdn.net', 20);
```
    
but was...

```php
$config->declareResponseOption('thiscdn', 'www.customer.net.thiscdn.net', 20);
```

Now let's update the production code in OpenmixApplication.php
by changing the $providers array defined at line 9 from

```php
public $providers = array(
    'origin' => 'origin.customer.net',
    'thiscdn' => 'www.customer.net.thiscdn.net');
```

to

```php
public $providers = array(
    'origin' => 'origin.customer.net',
    'thiscdn' => 'www2.customer.net.thiscdn.net');
```

Now running PHPUnit produces the desired result

    $ phpunit --verbose OpenmixApplicationTests.php 
    PHPUnit 3.6.7 by Sebastian Bergmann.
    
    ..
    <stuff omitted>
    
    Time: 1 second, Memory: 5.50Mb
    
    OK (2 tests, 28 assertions)

This process of writing test code first, then updating production code to pass
the unit tests is an example of
[Test-Driven Development](http://en.wikipedia.org/wiki/Test-driven_development>).

## Fallbacks

The Fallback CNAME is a default response that can be returned for a few reasons:
 
* Switching between versions of your application, like when you upload a new
  script, will cause a very brief (milliseconds) time period of fallbacks.
  This occurs as the new script is being initialized after the old one is removed.
* If Openmix is overloaded it will respond with the Fallback CNAME since this
  causes less load on the service. This is extremely rare, and I'm not sure if
  it has ever happened.
* Your application causes an error of some kind. If this is the case you are
  likely to see many many fallback responses.
 
Seeing a small number of fallback responses occasionally is fine. However, a
large number of fallbacks happening frequently means something isn't right
and you should dig into it, likely by contacting [Cedexis
Support](http://www.cedexis.com/support/).

Every Openmix application has an associated fallback CNAME, which is specified
when uploading or updating it in the Portal. Every application should be
programmed such that all execution paths result in some kind of provider
selection, even if it's just to call

```php
$utilities->selectRandom();
```

## Going further

If you'd like to get deeper into writing Openmix applications, check out
[Writing Openmix Applications|writingapplications].
