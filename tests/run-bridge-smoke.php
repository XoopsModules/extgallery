<?php

declare(strict_types=1);

$xoops4Root = getenv('XOOPS4_ROOT');
$autoload = is_string($xoops4Root) && $xoops4Root !== ''
    ? rtrim(str_replace('\\', '/', $xoops4Root), '/') . '/xoops_lib/vendor/autoload.php'
    : dirname(__DIR__, 3) . '/xoops_lib/vendor/autoload.php';
if (!is_file($autoload)) {
    throw new RuntimeException('Set XOOPS4_ROOT to an XOOPS 4 htdocs directory containing the XMF 2 autoloader.');
}
require $autoload;
if (!interface_exists(\Xmf\Bridge\EntityRepositoryInterface::class)) {
    throw new RuntimeException('The selected runtime does not provide XMF 2 Bridge contracts.');
}

spl_autoload_register(static function (string $class): void {
    $prefix = 'XoopsModules\\Extgallery\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $file = dirname(__DIR__) . '/class/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

defined('XOBJ_DTYPE_INT') || define('XOBJ_DTYPE_INT', 1);
defined('XOBJ_DTYPE_TXTBOX') || define('XOBJ_DTYPE_TXTBOX', 2);
defined('XOBJ_DTYPE_TXTAREA') || define('XOBJ_DTYPE_TXTAREA', 3);
defined('XOBJ_DTYPE_OTHER') || define('XOBJ_DTYPE_OTHER', 5);

$definitions = \XoopsModules\Extgallery\Modern\BridgeManifest::definitions();
foreach ($definitions as $definition) {
    $entityClass = $definition['entity'];
    $schemaClass = $definition['schema'];
    $repositoryClass = $definition['repository'];
    foreach ($definition['rows'] as $row) {
        if ($entityClass::fromArray($row)->toArray() !== $row) {
            throw new RuntimeException($definition['table'] . ' entity round-trip failed.');
        }
    }
    $row = $definition['rows'][0];
    if ($schemaClass::create()->fieldNames() !== array_keys($row)) {
        throw new RuntimeException($definition['table'] . ' schema fields differ from the install schema.');
    }
    if (!is_subclass_of($repositoryClass, \Xmf\Bridge\EntityRepositoryInterface::class)) {
        throw new RuntimeException($repositoryClass . ' does not implement the XMF bridge repository contract.');
    }
}

fwrite(STDOUT, 'extgallery bridge smoke passed (' . count($definitions) . " table(s)).\n");