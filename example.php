<?php

/**
 * List the classes declared in a PHP source file without executing it.
 *
 * Run `php example.php` from the repository root after installing the Composer dependencies.
 */

use phpDocumentor\Reflection\Php\Project;

include 'vendor/autoload.php';

// Create a project factory with the default strategies.
$projectFactory = \phpDocumentor\Reflection\Php\ProjectFactory::createInstance();

// Wrap each source file in a LocalFile.
$files = [ new \phpDocumentor\Reflection\File\LocalFile('tests/example.file.php') ];

// Build a project describing the elements declared in the source files.
/** @var Project $project */
$project = $projectFactory->create('MyProject', $files);

// Project files are indexed by path.
echo 'List all classes in the example source file: ' . PHP_EOL;

/** @var \phpDocumentor\Reflection\Php\Class_ $class */
foreach ($project->getFiles()['tests/example.file.php']->getClasses() as $class) {
    echo '- ' . $class->getFqsen() . PHP_EOL;
}
