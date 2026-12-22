<?php declare(strict_types=1);

use SanderMuller\PhpstanPreset\Preset;

return Preset::package()
    ->withExcludePaths([
        'src/Testing/PestExpectations.php',
    ])
    ->withParameters([
        'cognitive_complexity' => ['class' => 150],
        'type_coverage' => [
            'return' => 95,
            'param' => 95,
        ],
        'type_perfect' => [
            'narrow_param' => false,
            'no_param_type_removal' => true,
            'no_isset_on_object' => true,
            'no_empty_on_object' => true,
        ],
    ])
    // PHPUnit's AssertionFailedError / ExpectationFailedException are
    // marked @internal but legitimately referenced from tests.
    ->withIgnoredError(identifier: 'classConstant.internalClass', paths: ['tests/'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'missingType.iterableValue', paths: ['tests/'], reportUnmatched: false)
    // VersionedTransaction is a partial port of Solana's JS SDK; the
    // buffer-driven deserialiser uses `mixed` array reads that PHPStan
    // narrows poorly. Tracked for cleanup separately.
    ->withIgnoredError(identifier: 'method.nonObject', paths: ['src/VersionedTransaction.php'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'argument.type', paths: ['src/VersionedTransaction.php'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'assignOp.invalid', paths: ['src/VersionedTransaction.php'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'binaryOp.invalid', paths: ['src/VersionedTransaction.php'], reportUnmatched: false)
    ->withIgnoredError(identifier: 'missingType.iterableValue', paths: ['src/VersionedTransaction.php'], reportUnmatched: false)
    // Borsh's (de)serialiser is schema-driven: field/variant names come from
    // the schema at runtime, so dynamic property access is intrinsic to the
    // design and not a refactor candidate.
    ->withIgnoredError(identifier: 'property.dynamicName', paths: ['src/Borsh/Borsh.php'], reportUnmatched: false)
    ->build();
