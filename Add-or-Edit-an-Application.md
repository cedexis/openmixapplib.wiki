Community contributions to the Openmix application library are encouraged. We'd be delighted to receive your pull request.

Documentation on [[getting started writing Openmix applications|Your-First-Openmix-Application]], [[the details of Openmix applications|Writing-Openmix-Applications]], and the [[Openmix API|Openmix-API]] are all available in this wiki.

# Editing an existing application

1. Start by [forking](http://help.github.com/fork-a-repo/) the Openmix application library through GitHub, if you haven't already
2. Make your changes to any of the applications and supporting files such as tests
3. Update the readme file for the application with these commands

    ```
    cd openmixapplib
    scripts/update-readmes.rb
    ```
4. Send a [pull request](http://help.github.com/send-pull-requests/) with your changes
5. We'll review the changes and merge them into the application library

# Adding a new application

1. Start by [forking](http://help.github.com/fork-a-repo/) the Openmix application library through GitHub, if you haven't already
2. Copy the existing application that most closely matches what your new application will do, or start from scratch by using the app template in `apps/template`
3. Craft your application and write it's unit tests; make sure all the tests are passing
4. Generate the readme file for the application with these commands:

    ```
    cd openmixapplib
    scripts/update-readmes.rb
    ```
5. Send a [pull request](http://help.github.com/send-pull-requests/) with your changes
6. We'll review the changes and merge them into the application library