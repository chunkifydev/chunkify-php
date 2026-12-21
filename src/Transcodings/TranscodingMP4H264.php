<?php

declare(strict_types=1);

namespace Chunkify\Transcodings;

use Chunkify\Core\Attributes\Optional;
use Chunkify\Core\Attributes\Required;
use Chunkify\Core\Concerns\SdkModel;
use Chunkify\Core\Contracts\BaseModel;
use Chunkify\Transcodings\TranscodingMP4H264\AudioSamplerate;
use Chunkify\Transcodings\TranscodingMP4H264\Channels;
use Chunkify\Transcodings\TranscodingMP4H264\Level;
use Chunkify\Transcodings\TranscodingMP4H264\Movflags;
use Chunkify\Transcodings\TranscodingMP4H264\Pixfmt;
use Chunkify\Transcodings\TranscodingMP4H264\Preset;
use Chunkify\Transcodings\TranscodingMP4H264\Profilev;

/**
 * @phpstan-type TranscodingMP4H264Shape = array{
 *   id: 'mp4_h264',
 *   audioBitrate?: int|null,
 *   audioSamplerate?: null|AudioSamplerate|value-of<AudioSamplerate>,
 *   bufsize?: int|null,
 *   channels?: null|Channels|value-of<Channels>,
 *   crf?: int|null,
 *   disableAudio?: bool|null,
 *   disableVideo?: bool|null,
 *   duration?: float|null,
 *   framerate?: float|null,
 *   gop?: int|null,
 *   height?: int|null,
 *   level?: null|Level|value-of<Level>,
 *   maxrate?: int|null,
 *   movflags?: null|Movflags|value-of<Movflags>,
 *   perTitle?: bool|null,
 *   pixfmt?: null|Pixfmt|value-of<Pixfmt>,
 *   preset?: null|Preset|value-of<Preset>,
 *   profilev?: null|Profilev|value-of<Profilev>,
 *   seek?: float|null,
 *   videoBitrate?: int|null,
 *   width?: int|null,
 *   x264Keyint?: int|null,
 * }
 */
final class TranscodingMP4H264 implements BaseModel
{
    /** @use SdkModel<TranscodingMP4H264Shape> */
    use SdkModel;

    /**
     * Id specifies the output format.
     *
     * @var 'mp4_h264' $id
     */
    #[Required]
    public string $id = 'mp4_h264';

    /**
     * AudioBitrate specifies the output audio bitrate in bits per second. Defaults to 128000.
     * Ignored when the source has no audio.
     */
    #[Optional('audio_bitrate')]
    public ?int $audioBitrate;

    /**
     * AudioSamplerate specifies the output sample rate in Hz. Defaults to 48000. WebM Opus audio uses 48000.
     * Ignored when the source has no audio.
     *
     * @var value-of<AudioSamplerate>|null $audioSamplerate
     */
    #[Optional('audio_samplerate', enum: AudioSamplerate::class)]
    public ?int $audioSamplerate;

    /**
     * Bufsize specifies the video buffer size in bits, from 100000 through 50000000. H.264 and H.265 require maxrate. AV1 and VP9 require a bitrate-controlled mode.
     */
    #[Optional]
    public ?int $bufsize;

    /**
     * Channels specifies the output channel count. Defaults to stereo. Six channels means 5.1; eight means 7.1.
     * Ignored when the source has no audio.
     *
     * @var value-of<Channels>|null $channels
     */
    #[Optional(enum: Channels::class)]
    public ?int $channels;

    /**
     * Crf (Constant Rate Factor) controls the quality of the output video.
     * Lower values mean better quality but larger file size. Range: 16 to 35.
     * Recommended values: 18-28 for high quality, 23-28 for good quality, 28-35 for acceptable quality.
     */
    #[Optional]
    public ?int $crf;

    /**
     * DisableAudio omits the audio stream. Defaults to false. Audio settings cannot be combined with it.
     * A source without audio produces video only and ignores audio settings.
     */
    #[Optional('disable_audio')]
    public ?bool $disableAudio;

    /**
     * DisableVideo selects an audio-only AAC M4A export. Defaults to false. The source must contain audio.
     */
    #[Optional('disable_video')]
    public ?bool $disableVideo;

    /**
     * Duration specifies the requested output length in seconds. Defaults to the remaining source duration and is capped at the source end. Audio-only output must resolve to at least 0.001 seconds after trimming and sample rounding. The accepted interval determines the fixed price.
     */
    #[Optional]
    public ?float $duration;

    /**
     * Framerate specifies the output video frame rate. Defaults to the source rate and must be between 0.001 and 240 fps.
     */
    #[Optional]
    public ?float $framerate;

    /**
     * Gop specifies the maximum keyframe interval in frames. Defaults to four seconds at the accepted frame rate, capped at 960 frames.
     */
    #[Optional]
    public ?int $gop;

    /**
     * Height specifies the output dimension in pixels. Use -2 or omit one dimension to preserve the source aspect ratio. Explicit dimensions must be 2 to 7680 and even. Omitting both preserves the source dimensions rounded down to even pixels.
     */
    #[Optional]
    public ?int $height;

    /**
     * Level specifies the H.264 decoder level using its two-digit representation, such as 41 for level 4.1. The dimensions, frame rate and rate controls must fit this level and the effective profile. Omitted rate limits resolve to level-compatible defaults.
     *
     * @var value-of<Level>|null $level
     */
    #[Optional(enum: Level::class)]
    public ?int $level;

    /**
     * Maxrate specifies the video buffer maximum rate in bits per second, from 100000 through 50000000. H.264 and H.265 require bufsize. VP9 requires video_bitrate; AV1 requires CRF mode.
     */
    #[Optional]
    public ?int $maxrate;

    /**
     * Movflags specifies MP4 packaging. Defaults to faststart, which places playback metadata before the media.
     *
     * @var value-of<Movflags>|null $movflags
     */
    #[Optional(enum: Movflags::class)]
    public ?string $movflags;

    /**
     * PerTitle enables independent content-based bitrate prediction for each part of the video. Analysis uses only the selected trim interval. Defaults to false. Explicit rate-control settings cannot be combined with it.
     */
    #[Optional('per_title')]
    public ?bool $perTitle;

    /**
     * Pixfmt specifies the output pixel format. Defaults to yuv420p. The selected profile must support it.
     *
     * @var value-of<Pixfmt>|null $pixfmt
     */
    #[Optional(enum: Pixfmt::class)]
    public ?string $pixfmt;

    /**
     * Preset specifies the encoding speed preset. Valid values (from fastest to slowest):
     * - ultrafast: Fastest encoding, lowest quality
     * - superfast: Very fast encoding, lower quality
     * - veryfast: Fast encoding, moderate quality
     * - faster: Faster encoding, good quality
     * - fast: Fast encoding, better quality
     * - medium: Balanced preset, best quality
     *
     * @var value-of<Preset>|null $preset
     */
    #[Optional(enum: Preset::class)]
    public ?string $preset;

    /**
     * Profilev specifies the H.264 profile. Valid values:
     * - baseline: Basic profile, good for mobile devices
     * - main: Main profile, good for most applications
     * - high: High profile, best quality but requires more processing
     * - high10: High 10-bit profile, supports 10-bit color
     * - high422: High 4:2:2 profile, supports 4:2:2 color sampling
     * - high444: High 4:4:4 profile, supports 4:4:4 color sampling
     *
     * @var value-of<Profilev>|null $profilev
     */
    #[Optional(enum: Profilev::class)]
    public ?string $profilev;

    /**
     * Seek specifies the start in source seconds. Defaults to zero and must precede the source end. The accepted interval uses the output frame or sample timeline. Audio-only output must retain at least 0.001 seconds after sample rounding.
     */
    #[Optional]
    public ?float $seek;

    /**
     * VideoBitrate specifies the target video bitrate in bits per second, from 1000 through 100000000. Omit it for CRF or per-title encoding.
     */
    #[Optional('video_bitrate')]
    public ?int $videoBitrate;

    /**
     * Width specifies the output dimension in pixels. Use -2 or omit one dimension to preserve the source aspect ratio. Explicit dimensions must be 2 to 7680 and even. Omitting both preserves the source dimensions rounded down to even pixels.
     */
    #[Optional]
    public ?int $width;

    /**
     * X264KeyInt specifies the maximum number of frames between keyframes for H.264 encoding.
     * Range: 1 to 960. Higher values can improve compression but may affect seeking.
     */
    #[Optional('x264_keyint')]
    public ?int $x264Keyint;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param AudioSamplerate|value-of<AudioSamplerate>|null $audioSamplerate
     * @param Channels|value-of<Channels>|null $channels
     * @param Level|value-of<Level>|null $level
     * @param Movflags|value-of<Movflags>|null $movflags
     * @param Pixfmt|value-of<Pixfmt>|null $pixfmt
     * @param Preset|value-of<Preset>|null $preset
     * @param Profilev|value-of<Profilev>|null $profilev
     */
    public static function with(
        ?int $audioBitrate = null,
        AudioSamplerate|int|null $audioSamplerate = null,
        ?int $bufsize = null,
        Channels|int|null $channels = null,
        ?int $crf = null,
        ?bool $disableAudio = null,
        ?bool $disableVideo = null,
        ?float $duration = null,
        ?float $framerate = null,
        ?int $gop = null,
        ?int $height = null,
        Level|int|null $level = null,
        ?int $maxrate = null,
        Movflags|string|null $movflags = null,
        ?bool $perTitle = null,
        Pixfmt|string|null $pixfmt = null,
        Preset|string|null $preset = null,
        Profilev|string|null $profilev = null,
        ?float $seek = null,
        ?int $videoBitrate = null,
        ?int $width = null,
        ?int $x264Keyint = null,
    ): self {
        $self = new self;

        null !== $audioBitrate && $self['audioBitrate'] = $audioBitrate;
        null !== $audioSamplerate && $self['audioSamplerate'] = $audioSamplerate;
        null !== $bufsize && $self['bufsize'] = $bufsize;
        null !== $channels && $self['channels'] = $channels;
        null !== $crf && $self['crf'] = $crf;
        null !== $disableAudio && $self['disableAudio'] = $disableAudio;
        null !== $disableVideo && $self['disableVideo'] = $disableVideo;
        null !== $duration && $self['duration'] = $duration;
        null !== $framerate && $self['framerate'] = $framerate;
        null !== $gop && $self['gop'] = $gop;
        null !== $height && $self['height'] = $height;
        null !== $level && $self['level'] = $level;
        null !== $maxrate && $self['maxrate'] = $maxrate;
        null !== $movflags && $self['movflags'] = $movflags;
        null !== $perTitle && $self['perTitle'] = $perTitle;
        null !== $pixfmt && $self['pixfmt'] = $pixfmt;
        null !== $preset && $self['preset'] = $preset;
        null !== $profilev && $self['profilev'] = $profilev;
        null !== $seek && $self['seek'] = $seek;
        null !== $videoBitrate && $self['videoBitrate'] = $videoBitrate;
        null !== $width && $self['width'] = $width;
        null !== $x264Keyint && $self['x264Keyint'] = $x264Keyint;

        return $self;
    }

    /**
     * Id specifies the output format.
     *
     * @param 'mp4_h264' $id
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * AudioBitrate specifies the output audio bitrate in bits per second. Defaults to 128000.
     * Ignored when the source has no audio.
     */
    public function withAudioBitrate(int $audioBitrate): self
    {
        $self = clone $this;
        $self['audioBitrate'] = $audioBitrate;

        return $self;
    }

    /**
     * AudioSamplerate specifies the output sample rate in Hz. Defaults to 48000. WebM Opus audio uses 48000.
     * Ignored when the source has no audio.
     *
     * @param AudioSamplerate|value-of<AudioSamplerate> $audioSamplerate
     */
    public function withAudioSamplerate(
        AudioSamplerate|int $audioSamplerate
    ): self {
        $self = clone $this;
        $self['audioSamplerate'] = $audioSamplerate;

        return $self;
    }

    /**
     * Bufsize specifies the video buffer size in bits, from 100000 through 50000000. H.264 and H.265 require maxrate. AV1 and VP9 require a bitrate-controlled mode.
     */
    public function withBufsize(int $bufsize): self
    {
        $self = clone $this;
        $self['bufsize'] = $bufsize;

        return $self;
    }

    /**
     * Channels specifies the output channel count. Defaults to stereo. Six channels means 5.1; eight means 7.1.
     * Ignored when the source has no audio.
     *
     * @param Channels|value-of<Channels> $channels
     */
    public function withChannels(Channels|int $channels): self
    {
        $self = clone $this;
        $self['channels'] = $channels;

        return $self;
    }

    /**
     * Crf (Constant Rate Factor) controls the quality of the output video.
     * Lower values mean better quality but larger file size. Range: 16 to 35.
     * Recommended values: 18-28 for high quality, 23-28 for good quality, 28-35 for acceptable quality.
     */
    public function withCrf(int $crf): self
    {
        $self = clone $this;
        $self['crf'] = $crf;

        return $self;
    }

    /**
     * DisableAudio omits the audio stream. Defaults to false. Audio settings cannot be combined with it.
     * A source without audio produces video only and ignores audio settings.
     */
    public function withDisableAudio(bool $disableAudio): self
    {
        $self = clone $this;
        $self['disableAudio'] = $disableAudio;

        return $self;
    }

    /**
     * DisableVideo selects an audio-only AAC M4A export. Defaults to false. The source must contain audio.
     */
    public function withDisableVideo(bool $disableVideo): self
    {
        $self = clone $this;
        $self['disableVideo'] = $disableVideo;

        return $self;
    }

    /**
     * Duration specifies the requested output length in seconds. Defaults to the remaining source duration and is capped at the source end. Audio-only output must resolve to at least 0.001 seconds after trimming and sample rounding. The accepted interval determines the fixed price.
     */
    public function withDuration(float $duration): self
    {
        $self = clone $this;
        $self['duration'] = $duration;

        return $self;
    }

    /**
     * Framerate specifies the output video frame rate. Defaults to the source rate and must be between 0.001 and 240 fps.
     */
    public function withFramerate(float $framerate): self
    {
        $self = clone $this;
        $self['framerate'] = $framerate;

        return $self;
    }

    /**
     * Gop specifies the maximum keyframe interval in frames. Defaults to four seconds at the accepted frame rate, capped at 960 frames.
     */
    public function withGop(int $gop): self
    {
        $self = clone $this;
        $self['gop'] = $gop;

        return $self;
    }

    /**
     * Height specifies the output dimension in pixels. Use -2 or omit one dimension to preserve the source aspect ratio. Explicit dimensions must be 2 to 7680 and even. Omitting both preserves the source dimensions rounded down to even pixels.
     */
    public function withHeight(int $height): self
    {
        $self = clone $this;
        $self['height'] = $height;

        return $self;
    }

    /**
     * Level specifies the H.264 decoder level using its two-digit representation, such as 41 for level 4.1. The dimensions, frame rate and rate controls must fit this level and the effective profile. Omitted rate limits resolve to level-compatible defaults.
     *
     * @param Level|value-of<Level> $level
     */
    public function withLevel(Level|int $level): self
    {
        $self = clone $this;
        $self['level'] = $level;

        return $self;
    }

    /**
     * Maxrate specifies the video buffer maximum rate in bits per second, from 100000 through 50000000. H.264 and H.265 require bufsize. VP9 requires video_bitrate; AV1 requires CRF mode.
     */
    public function withMaxrate(int $maxrate): self
    {
        $self = clone $this;
        $self['maxrate'] = $maxrate;

        return $self;
    }

    /**
     * Movflags specifies MP4 packaging. Defaults to faststart, which places playback metadata before the media.
     *
     * @param Movflags|value-of<Movflags> $movflags
     */
    public function withMovflags(Movflags|string $movflags): self
    {
        $self = clone $this;
        $self['movflags'] = $movflags;

        return $self;
    }

    /**
     * PerTitle enables independent content-based bitrate prediction for each part of the video. Analysis uses only the selected trim interval. Defaults to false. Explicit rate-control settings cannot be combined with it.
     */
    public function withPerTitle(bool $perTitle): self
    {
        $self = clone $this;
        $self['perTitle'] = $perTitle;

        return $self;
    }

    /**
     * Pixfmt specifies the output pixel format. Defaults to yuv420p. The selected profile must support it.
     *
     * @param Pixfmt|value-of<Pixfmt> $pixfmt
     */
    public function withPixfmt(Pixfmt|string $pixfmt): self
    {
        $self = clone $this;
        $self['pixfmt'] = $pixfmt;

        return $self;
    }

    /**
     * Preset specifies the encoding speed preset. Valid values (from fastest to slowest):
     * - ultrafast: Fastest encoding, lowest quality
     * - superfast: Very fast encoding, lower quality
     * - veryfast: Fast encoding, moderate quality
     * - faster: Faster encoding, good quality
     * - fast: Fast encoding, better quality
     * - medium: Balanced preset, best quality
     *
     * @param Preset|value-of<Preset> $preset
     */
    public function withPreset(Preset|string $preset): self
    {
        $self = clone $this;
        $self['preset'] = $preset;

        return $self;
    }

    /**
     * Profilev specifies the H.264 profile. Valid values:
     * - baseline: Basic profile, good for mobile devices
     * - main: Main profile, good for most applications
     * - high: High profile, best quality but requires more processing
     * - high10: High 10-bit profile, supports 10-bit color
     * - high422: High 4:2:2 profile, supports 4:2:2 color sampling
     * - high444: High 4:4:4 profile, supports 4:4:4 color sampling
     *
     * @param Profilev|value-of<Profilev> $profilev
     */
    public function withProfilev(Profilev|string $profilev): self
    {
        $self = clone $this;
        $self['profilev'] = $profilev;

        return $self;
    }

    /**
     * Seek specifies the start in source seconds. Defaults to zero and must precede the source end. The accepted interval uses the output frame or sample timeline. Audio-only output must retain at least 0.001 seconds after sample rounding.
     */
    public function withSeek(float $seek): self
    {
        $self = clone $this;
        $self['seek'] = $seek;

        return $self;
    }

    /**
     * VideoBitrate specifies the target video bitrate in bits per second, from 1000 through 100000000. Omit it for CRF or per-title encoding.
     */
    public function withVideoBitrate(int $videoBitrate): self
    {
        $self = clone $this;
        $self['videoBitrate'] = $videoBitrate;

        return $self;
    }

    /**
     * Width specifies the output dimension in pixels. Use -2 or omit one dimension to preserve the source aspect ratio. Explicit dimensions must be 2 to 7680 and even. Omitting both preserves the source dimensions rounded down to even pixels.
     */
    public function withWidth(int $width): self
    {
        $self = clone $this;
        $self['width'] = $width;

        return $self;
    }

    /**
     * X264KeyInt specifies the maximum number of frames between keyframes for H.264 encoding.
     * Range: 1 to 960. Higher values can improve compression but may affect seeking.
     */
    public function withX264Keyint(int $x264Keyint): self
    {
        $self = clone $this;
        $self['x264Keyint'] = $x264Keyint;

        return $self;
    }
}
