<?php

require_once('api/Goodgin.php');

class BankCard extends Goodgin
{
    public function checkout_form($order_id, $view_type)
    {

        $order = $this->orders->get_order((int)$order_id);
        $payment_method = $this->payment->get_payment_method($order->payment_method_id);
        $payment_settings = $this->payment->get_payment_settings($payment_method->id);
        $amount = $this->money->convert($order->payment_price, $payment_method->currency_id, false);

        $this->design->assign('payment_settings', $payment_settings);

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
