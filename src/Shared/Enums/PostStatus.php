<?php
/**
 * Post Status Enum.
 *
 * @package WPBoilerplateStarter\Shared\Enums
 */

namespace WPBoilerplateStarter\Shared\Enums;

defined('ABSPATH') || exit;

/**
 * Enum PostStatus
 *
 * WordPress post status values.
 */
enum PostStatus: string {
    case PUBLISH = 'publish';
    case DRAFT = 'draft';
    case PENDING = 'pending';
    case PRIVATE = 'private';
    case TRASH = 'trash';
    case AUTO_DRAFT = 'auto-draft';
    case INHERIT = 'inherit';
    case FUTURE = 'future';
}
