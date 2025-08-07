<?php

namespace Webkul\Shop\Listeners;

use Webkul\Shop\Mail\Order\InvoicedNotification;
use Webkul\Shop\Mail\Order\DuplicateInvoiceNotification;

class Invoice extends Base
{
    /**
     * After order is created
     *
     * @param  \Webkul\Sale\Contracts\Invoice  $invoice
     * @return void
     */
    public function afterCreated($invoice)
    {
        try {
            if (! core()->getConfigData('emails.general.notifications.emails.general.notifications.new_invoice')) {
                return;
            }

            $this->prepareMail($invoice, new InvoicedNotification($invoice));

            $invoice->query()->update(['email_sent' => 1]);
        } catch (\Exception $e) {
            report($e);
        }
    }

    /**
     * Send duplicate invoice mail.
     *
     * @param  \Webkul\Sale\Contracts\Invoice  $invoice
     * @return void
     */
    public function sendDuplicateInvoiceMail($invoice)
    {
        try {
            $this->prepareMail($invoice, new DuplicateInvoiceNotification($invoice));
        } catch (\Exception $e) {
            report($e);
        }
    }
}
