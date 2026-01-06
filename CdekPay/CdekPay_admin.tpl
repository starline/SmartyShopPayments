{if $fee_amount>0}
    <div>
        <span class='property'>Комиссия сервиса CDEK: </span>{$payment_settings->fee}% (<b>{$fee_amount|convert}
            {$payment_currency->sign}</b>)
    </div>
{/if}
{if $tax_amount>0}
    <div>
        <span class='property'>Налоги ИП: </span>{$payment_settings->tax}% (<b>{$tax_amount|convert}
            {$payment_currency->sign}</b>)
    </div>
{/if}
{if $sum_fee_tax}
    <div class="mt-20">
        <span class='property'>Всего издержек: </span>{(($sum_fee_tax/$order->payment_price)*100)|price_format:2}%
        (<b>{$sum_fee_tax|convert}
            {$payment_currency->sign}</b>)
    </div>
{/if}