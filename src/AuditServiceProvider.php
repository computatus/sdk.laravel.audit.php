<?php
declare(strict_types=1);

namespace Computatus\Sdk\Laravel\Audit;

use Illuminate\Support\ServiceProvider;

class AuditServiceProvider extends ServiceProvider {

  /**
   * Bootstrap the service provider.
   *
   * @return void
   */
  public function boot(): void {
    $this->registerPublishing();
  }

  /**
   * Register the package's publishable resources.
   *
   * @return void
   */
  private function registerPublishing(): void {
    if ($this->app->runningInConsole()) {
      $this->publishes([
        __DIR__.'/../config/audit.php' => base_path('config/audit.php'),
      ], 'config');
    }
  }

}
