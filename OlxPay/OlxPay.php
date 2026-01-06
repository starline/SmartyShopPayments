<?php

require_once('api/Goodgin.php');

class OlxPay extends Goodgin
{
    public function checkout_form($order_id, $view_type)
    {

        if (!empty($order_id)) {
            $order = $this->orders->get_order((int)$order_id);

            $payment_method = $this->payment->get_payment_method($order->payment_method_id);
            $payment_settings = $this->payment->get_payment_settings($payment_method->id);
            $payment_currency = $this->money->get_currency(intval($payment_method->currency_id));

            if (empty($payment_settings->tax_inside)) {
                $payment_settings->tax_inside = 0;
            }

            if (empty($payment_settings->fee_inside)) {
                $payment_settings->fee_inside = 0;
            }
            $tax_inside_amount = $this->money->convert($order->total_price * $payment_settings->tax_inside / 100, $payment_method->currency_id, false);
            $fee_inside_amount = $payment_settings->fee_inside;

            if ($tax_inside_amount == 0 and $fee_inside_amount == 0) {
                return false;
            }

            $this->design->assign('payment_settings', $payment_settings);
            $this->design->assign('payment_currency', $payment_currency);

            $this->design->assign('tax_inside_amount', $tax_inside_amount);
            $this->design->assign('fee_inside_amount', $fee_inside_amount);


            // Проверим сущестование файла
            if(!empty($view_type)) {
                $file_path = $this->config->payment_dir.$payment_method->module.'/'.$payment_method->module.'_'.$view_type.'.tpl';
                if (is_file($file_path)) {
                    return $this->design->fetch($file_path);
                }
            }

            return false;
        }
    }
}
