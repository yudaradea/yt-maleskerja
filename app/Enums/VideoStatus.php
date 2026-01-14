<?php

namespace App\Enums;

class VideoStatus
{
    // Initial
    public const DRAFT = 'draft';

    // AI pipeline
    public const SCRIPT_GENERATED   = 'script_generated';
    public const VOICE_GENERATED    = 'voice_generated';
    public const SUBTITLE_GENERATED = 'subtitle_generated';

    // Rendering
    public const RENDERING = 'rendering';
    public const RENDERED  = 'rendered';

    // Upload
    public const UPLOADING = 'uploading';
    public const UPLOADED  = 'uploaded';

    // Error & control
    public const FAILED = 'failed';
    public const CANCELLED = 'cancelled';

    /**
     * Semua status valid
     */
    public static function all(): array
    {
        return [
            self::DRAFT,
            self::SCRIPT_GENERATED,
            self::VOICE_GENERATED,
            self::SUBTITLE_GENERATED,
            self::RENDERING,
            self::RENDERED,
            self::UPLOADING,
            self::UPLOADED,
            self::FAILED,
            self::CANCELLED,
        ];
    }
}
