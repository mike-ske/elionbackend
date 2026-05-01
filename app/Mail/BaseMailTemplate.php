<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

abstract class BaseMailTemplate extends Mailable
{
    use Queueable;
    use SerializesModels;

    protected function shell(string $headline, string $body): string
    {
        return <<<HTML
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f7f7f7;padding:24px;font-family:Inter,-apple-system,sans-serif;color:#0a0a0a;">
          <tr>
            <td align="center">
              <table width="640" cellpadding="0" cellspacing="0" style="background:#ffffff;border:1px solid #e5e5e5;">
                <tr><td style="height:4px;background:#cc0000;"></td></tr>
                <tr><td style="padding:24px;">
                  <div style="font-size:12px;letter-spacing:.24em;text-transform:uppercase;color:#cc0000;margin-bottom:12px;">TeslaInvest</div>
                  <h1 style="font-size:26px;line-height:1.1;margin:0 0 12px;">{$headline}</h1>
                  <div style="font-size:14px;line-height:1.7;color:#4a4a4a;">{$body}</div>
                  <p style="margin-top:24px;font-size:11px;color:#8a8a8a;line-height:1.7;">
                    TeslaInvest is an independent investment platform not affiliated with Tesla, Inc. or Elon Musk.
                  </p>
                </td></tr>
              </table>
            </td>
          </tr>
        </table>
        HTML;
    }
}
