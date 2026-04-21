<div>
    <span class='property'>Налоги ИП: </span>{$payment_settings->tax}% (<b>{$tax_amount|convert}
        {$payment_currency->sign}</b>)
</div>

<h3>Квитанции</h3>

<div>
    <div class='form_line'>
        <label for='payment_name'>Наименование плательщика: </label>
        <input id='payment_name' autocomplete='off' type='text' name="order_settings[payment_name]"
            value="{$order->settings->payment_name}" />
    </div>

    <div class="btn_row">
        <a class='button' href="../exchange/payment/IpRu/callback.php?order_url={$order->url}&form_type=invoice"
            target="_blank" title="Сформировать Счет">Счет</a>
        <a class='button' href="../exchange/payment/IpRu/callback.php?order_url={$order->url}&form_type=nakladnaya"
            target="_blank" title="Сформировать Расходную накладную">Накладная</a>
        <a class='button' href="../exchange/payment/IpRu/callback.php?order_url={$order->url}&form_type=kp"
            target="_blank" title="Коммерческое предложение">КП</a>
    </div>
</div>