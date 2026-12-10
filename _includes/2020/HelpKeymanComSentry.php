<?php
  declare(strict_types=1);

  namespace Keyman\Site\com\keyman\help;

  require_once(__DIR__ . '/../../_common/KeymanSentry.php');
  require_once(__DIR__ . '/../../_common/SiteEnvironment.php');

  use Keyman\Site\Common\KeymanSentry;
  use Keyman\Site\Common\SiteEnvironment;

  class HelpKeymanComSentry {
    static function init() {
      KeymanSentry::Init(SiteEnvironment::$SENTRY_DSN_HELP_KEYMAN_COM);
    }
    static function GetBrowserHTML() {
      return KeymanSentry::GetBrowserHTML(SiteEnvironment::$SENTRY_DSN_HELP_KEYMAN_COM);
    }
  }