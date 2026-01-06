<?php

require_once('api/Goodgin.php');

class FopUa extends Goodgin
{
    public function checkout_form($order_id, $view_type)
    {

        if (!empty($order_id)) {

            $order = $this->orders->get_order((int)$order_id);
            $payment_method = $this->payment->get_payment_method($order->payment_method_id);
            $payment_settings = $this->payment->get_payment_settings($payment_method->id);
            $payment_currency = $this->money->get_currency(intval($payment_method->currency_id));

            $final_price = $order->total_price;

            // Учитываем стоимость доставки
            if ($order->separate_delivery == 0 and !empty($order->delivery_price)) {
                $final_price += $order->delivery_price;
            }

            $tax_amount = $this->money->convert(($final_price / ((100 - $payment_settings->tax) / 100)) - $final_price, $payment_method->currency_id, false);

            $this->design->assign('tax_amount', $tax_amount);
            $this->design->assign('payment_settings', $payment_settings);
            $this->design->assign('payment_currency', $payment_currency);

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
