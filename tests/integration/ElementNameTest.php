<?php

declare(strict_types=1);

namespace integration;

use phpDocumentor\Reflection\File\LocalFile;
use phpDocumentor\Reflection\Php\ProjectFactory;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\TestCase;

use function array_keys;

#[CoversNothing]
final class ElementNameTest extends TestCase
{
    public function testElementsAfterAnonymousClassKeepTheirFqsen(): void
    {
        $file = __DIR__ . '/data/ElementName/AnonymousClass.php';
        $project = ProjectFactory::createInstance()->create('My project', [new LocalFile($file)]);

        $classes = $project->getFiles()[$file]->getClasses();

        $this->assertSame(['\AnonymousClass\Factory', '\AnonymousClass\Second'], array_keys($classes));

        $factory = $classes['\AnonymousClass\Factory'];
        $this->assertSame(
            ['\AnonymousClass\Factory::create()', '\AnonymousClass\Factory::other()'],
            array_keys($factory->getMethods()),
        );
        $this->assertSame(['\AnonymousClass\Factory::AFTER'], array_keys($factory->getConstants()));
        $this->assertSame(
            ['\AnonymousClass\Second::method()'],
            array_keys($classes['\AnonymousClass\Second']->getMethods()),
        );
    }

    public function testAnonymousClassAtTopLevelDoesNotBreakFollowingClasses(): void
    {
        $file = __DIR__ . '/data/ElementName/TopLevel.php';
        $project = ProjectFactory::createInstance()->create('My project', [new LocalFile($file)]);

        $this->assertSame(['\TopLevelNamed'], array_keys($project->getFiles()[$file]->getClasses()));
    }

    public function testSeveralGlobalNamespaceBlocksKeepTheirFqsen(): void
    {
        $file = __DIR__ . '/data/ElementName/GlobalNamespaces.php';
        $project = ProjectFactory::createInstance()->create('My project', [new LocalFile($file)]);

        $classes = $project->getFiles()[$file]->getClasses();

        $this->assertSame(['\Foo\InFoo', '\InGlobal', '\InSecondGlobal'], array_keys($classes));
        $this->assertSame(
            ['\InSecondGlobal::method()'],
            array_keys($classes['\InSecondGlobal']->getMethods()),
        );
    }
}
