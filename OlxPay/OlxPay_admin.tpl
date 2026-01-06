{if ($tax_inside_amount > 0)}
    <div>

        <span class='property'>Комиссия сервиса внутреняя: </span> <span>{$payment_settings->tax_inside}% (<b
                class='color_red'>-{$tax_inside_amount|convert} {$payment_currency->sign}</b>)</span>
    </div>
{/if}

{if ($fee_inside_amount > 0)}
    <div>
        <span class='property'>Платеж сервису за операцию: </span>
        <span>
            <b class='color_red'>-{$fee_inside_amount|convert} {$payment_currency->sign}</b>
        </span>
    </div>
{/if}