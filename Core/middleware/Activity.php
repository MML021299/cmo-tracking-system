<?php

namespace Core\middleware;

use Core\App;
use Core\Database;

class Activity
{
  /**
   * Throttle writes: only update if the stored last_activity is older
   * than this many seconds. Prevents an UPDATE on every single request.
   */
  private const THROTTLE_SECONDS = 30;

  public function handle()
  {
    $userId = $_SESSION['user']['user_id'] ?? null;
    if (!$userId) {
      return;
    }

    try {
      $db = App::resolve(Database::class);

      // Only update if stale, to avoid hammering the users table
      $db->query(
        "UPDATE users
          SET last_activity = NOW()
          WHERE id = :id
          AND (last_activity IS NULL
          OR last_activity < (NOW() - INTERVAL :throttle SECOND))",
        [
          'id'       => $userId,
          'throttle' => self::THROTTLE_SECONDS,
        ]
      );
    } catch (\Throwable $e) {
      error_log('LastActivity middleware error: ' . $e->getMessage());
    }
  }
}