<?php

namespace App\Support;

use Composer\Script\Event;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\ComposerScripts as LaravelComposerScripts;
use Illuminate\Foundation\PackageManifest;

class ComposerScripts
{
    /**
     * Handle post-autoload-dump in-process so shared hosts with proc_open disabled can deploy cleanly.
     */
    public static function postAutoloadDump(Event $event): void
    {
        LaravelComposerScripts::postAutoloadDump($event);

        $vendorDir = $event->getComposer()->getConfig()->get('vendor-dir');
        $basePath = dirname($vendorDir);

        if (! class_exists(PackageManifest::class)) {
            return;
        }

        $app = new Application($basePath);
        $files = new Filesystem();

        (new PackageManifest(
            $files,
            $basePath,
            $app->getCachedPackagesPath()
        ))->build();
    }
}
