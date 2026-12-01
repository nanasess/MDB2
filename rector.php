<?php

declare(strict_types=1);

/*
 * Rector only checks for deprecations here (CI runs it with --dry-run).
 *
 * The rules are listed one by one instead of using the PHP sets: the sets
 * also rewrite code into newer syntax, but the library has to keep parsing
 * on PHP 5.3. Only the rules from the PHP 8.1 to 8.6 sets that fix a
 * deprecation with code PHP 5.3 can run are listed. When Rector gains a set
 * for a newer PHP version, add its rules here and raise withPhpVersion().
 *
 * withPhpVersion() is the newest PHP version to check against, not the
 * oldest one the library supports. Each rule only runs when the target
 * version has the deprecation it fixes.
 */

use PhpParser\Node\Expr\Cast\Bool_;
use PhpParser\Node\Expr\Cast\Double;
use PhpParser\Node\Expr\Cast\Int_;
use PhpParser\Node\Expr\Cast\String_;
use Rector\Config\RectorConfig;
use Rector\Php81\Rector\FuncCall\NullToStrictIntPregSlitFuncCallLimitArgRector;
use Rector\Php81\Rector\FuncCall\NullToStrictStringFuncCallArgRector;
use Rector\Php82\Rector\Encapsed\VariableInStringInterpolationFixerRector;
use Rector\Php82\Rector\FuncCall\Utf8DecodeEncodeToMbConvertEncodingRector;
use Rector\Php82\Rector\New_\FilesystemIteratorSkipDotsRector;
use Rector\Php83\Rector\FuncCall\RemoveGetClassGetParentClassNoArgsRector;
use Rector\Php84\Rector\FuncCall\AddEscapeArgumentRector;
use Rector\Php85\Rector\FuncCall\ArrayKeyExistsNullToEmptyStringRector;
use Rector\Php85\Rector\FuncCall\ChrArgModuloRector;
use Rector\Php85\Rector\FuncCall\OrdSingleByteRector;
use Rector\Php85\Rector\FuncCall\RemoveFinfoBufferContextArgRector;
use Rector\Php85\Rector\ShellExec\ShellExecFunctionCallOverBackticksRector;
use Rector\Php85\Rector\Switch_\ColonAfterSwitchCaseRector;
use Rector\Removing\Rector\FuncCall\RemoveFuncCallArgRector;
use Rector\Removing\ValueObject\RemoveFuncCallArg;
use Rector\Renaming\Rector\Cast\RenameCastRector;
use Rector\Renaming\Rector\ConstFetch\RenameConstantRector;
use Rector\Renaming\Rector\FuncCall\RenameFunctionRector;
use Rector\Renaming\ValueObject\RenameCast;
use Rector\ValueObject\PhpVersion;

return RectorConfig::configure()
    ->withPhpVersion(PhpVersion::PHP_86)
    ->withPaths(array(
        __DIR__ . '/MDB2.php',
        __DIR__ . '/MDB2',
        __DIR__ . '/tests',
    ))
    ->withRules(array(
        // PHP 8.1: null passed to a non-nullable internal function parameter
        NullToStrictStringFuncCallArgRector::class,
        NullToStrictIntPregSlitFuncCallLimitArgRector::class,
        // PHP 8.2: "${var}" interpolation, utf8_encode() / utf8_decode()
        VariableInStringInterpolationFixerRector::class,
        Utf8DecodeEncodeToMbConvertEncodingRector::class,
        FilesystemIteratorSkipDotsRector::class,
        // PHP 8.3: get_class() / get_parent_class() without an argument
        RemoveGetClassGetParentClassNoArgsRector::class,
        // PHP 8.4: the default of the $escape parameter of the CSV functions
        AddEscapeArgumentRector::class,
        // PHP 8.5
        ArrayKeyExistsNullToEmptyStringRector::class,
        ChrArgModuloRector::class,
        OrdSingleByteRector::class,
        RemoveFinfoBufferContextArgRector::class,
        ShellExecFunctionCallOverBackticksRector::class,
        ColonAfterSwitchCaseRector::class,
    ))
    // Not listed: the PHP 8.5 RenameMethodRector / RenameClassConstFetchRector
    // configurations (the new PDO names need PHP 8.4) and RemoveFuncCallRector
    // (removing curl_close() and the like leaves the handle open on PHP 7).
    ->withConfiguredRule(RenameCastRector::class, array(
        // PHP 8.5: non-canonical cast names
        new RenameCast(Int_::class, Int_::KIND_INTEGER, Int_::KIND_INT),
        new RenameCast(Bool_::class, Bool_::KIND_BOOLEAN, Bool_::KIND_BOOL),
        new RenameCast(Double::class, Double::KIND_DOUBLE, Double::KIND_FLOAT),
        new RenameCast(String_::class, String_::KIND_BINARY, String_::KIND_STRING),
    ))
    ->withConfiguredRule(RenameFunctionRector::class, array(
        // PHP 8.5
        'socket_set_timeout' => 'stream_set_timeout',
        'mysqli_execute' => 'mysqli_stmt_execute',
        // PHP 8.6: function aliases
        'is_integer' => 'is_int',
        'is_long' => 'is_int',
        'is_double' => 'is_float',
        'doubleval' => 'floatval',
        '_' => 'gettext',
    ))
    ->withConfiguredRule(RenameConstantRector::class, array(
        // PHP 8.5
        'FILTER_DEFAULT' => 'FILTER_UNSAFE_RAW',
    ))
    ->withConfiguredRule(RemoveFuncCallArgRector::class, array(
        // PHP 8.5
        new RemoveFuncCallArg('openssl_pkey_derive', 2),
        new RemoveFuncCallArg('get_defined_functions', 0),
        // PHP 8.6: define() with $case_insensitive
        new RemoveFuncCallArg('define', 2),
    ));
