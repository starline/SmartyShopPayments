<?php

// Работаем в корневой директории
chdir('../../../');
require_once('api/Goodgin.php');
$goodgin = new Goodgin();

//create a PDF object
require_once('goodgin/libs/tcpdf/tcpdf.php');
$pdf = new TCPDF();

$pdf->setPDFVersion('1.6');
$pdf->SetFont('dejavusanscondensed', '', 8);

// Отображаем документ по ссылке на заказ
$order_url = $goodgin->request->get('order_url', 'string');
$form_type = $goodgin->request->get('form_type', 'string');

// Для безопасности, предоставляем доступ к квитаанциям только по order_url
if (!empty($order_url)) {
    $order = $goodgin->orders->get_order($order_url);

    if (empty($order)) {
        err('Оплачиваемый заказ не найден');
    }

    if (!empty($order->settings->payment_name)) {
        $name = $order->settings->payment_name;
    }

    if (empty($name)) {
        $name = $order->name;
        if (!empty($order->address)) {
            $name .= ', '. $order->address;
        }
    }

    // По-умолчанию формируем счет
    $form_type = ($form_type) ? $form_type : 'invoice';

    $payment_method = $goodgin->payment->get_payment_method($order->payment_method_id);
    $payment_settings = $goodgin->payment->get_payment_settings($payment_method->id);
    $delivery_method = $goodgin->delivery->get_delivery_method($order->delivery_id);

    $recipient = $payment_settings->recipient;
    $recipient_adress = $payment_settings->recipient_adress;
    $ipn = $payment_settings->ipn;
    $account = $payment_settings->account;
    $bank = $payment_settings->bank;
    $mfo = $payment_settings->mfo;
    $edrpou = $payment_settings->edrpou;
    $banknote = $payment_settings->banknote;
    $pence = $payment_settings->pense;
    $tax = $payment_settings->tax;
    $payment_amount = $goodgin->money->convert($order->payment_price, $payment_method->currency_id, false);

    //set document properties
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    $pdf->setPageOrientation('P');

    //set font for the entire document
    $pdf->SetTextColor(0, 0, 0);

    //set up a page
    $pdf->AddPage();
    $pdf->SetDisplayMode('real');
    $pdf->SetFontSize(8);

    $x = 10;
    $y = 10;


    if ($form_type == "invoice") {

        // Первая рамка
        $pdf->SetLineStyle(array('dash' => 0));
        $pdf->SetXY($x, $y);
        $pdf->Cell(190, 17, '', 1, 0, 'C', 0);

        $pdf->SetXY($x + 5, $y + 3);
        $pdf->Write(2, "Увага! Оплата цього рахунку означає погодження з умовами поставки товарів. Повідомлення про оплату є обов'язковим, в іншому випадку не гарантується наявність товарів на складі. Товар відпускається за фактом надходження коштів на р/р Постачальника. Cамовивозом, за наявності довіреності та паспорта або відправлення транспортною компанією. " . PHP_EOL);
        $y += 25;
    }


    $pdf->SetXY($x, $y);
    $pdf->SetLineStyle(array('dash' => 0));
    $pdf->SetFontSize(15);

    // Форматируем дату создания счета
    $date = strtotime($order->date);
    if ($form_type == "invoice") {
        $pdf->Write(5, "Рахунок на оплату №$order->id від " . date("d.m.Y", $date));
    } elseif ($form_type == "vidatkova") {
        $pdf->Write(5, "Видаткова накладна №$order->id від " . date("d.m.Y", $date));
    }

    $pdf->Line($x, $y + 7, 200, $y + 7);

    $y += 17;
    $pdf->SetXY($x, $y);
    $pdf->SetFontSize(10);
    $pdf->Write(5, "Постачальник:");
    $pdf->Line($x + 1, $y + 5, 35, $y + 5);

    $x += 30;
    $pdf->SetXY($x, $y);
    $pdf->SetFontSize(12);
    $pdf->Write(5, "$recipient");

    $y += 8;
    $pdf->SetXY($x, $y);
    $pdf->SetFontSize(9);
    $pdf->Write(5, "Р/р $account,");

    $y += 5;
    $pdf->SetXY($x, $y);
    $pdf->Write(5, "Банк $bank', МФО $mfo,");

    $y += 5;
    $pdf->SetXY($x, $y);
    $pdf->Write(5, "Юр. адреса: $recipient_adress,");

    $y += 5;
    $pdf->SetXY($x, $y);
    $pdf->Write(5, "код за ЄДРПОУ $edrpou, ІПН $ipn");

    $y += 5;
    $pdf->SetXY($x, $y);
    $pdf->SetFontSize(8);
    $pdf->Write(5, "Не є платником податку на прибуток на загальних засадах");

    $y += 10;
    $x -= 30;
    $pdf->SetXY($x, $y);
    $pdf->SetFontSize(10);
    $pdf->Write(5, "Покупець:");
    $pdf->Line($x + 1, $y + 5, 28, $y + 5);

    $x += 30;
    $pdf->SetXY($x, $y);
    $pdf->SetFontSize(12);
    $pdf->Write(5, "$name");


    $y += 8;
    $x -= 30;
    $pdf->SetXY($x, $y);
    $pdf->SetFontSize(10);
    $pdf->Write(5, "Договір:");
    $pdf->Line($x + 1, $y + 5, 25, $y + 5);

    $x += 30;
    $pdf->SetXY($x, $y);
    $pdf->SetFontSize(12);
    $pdf->Write(5, "Основний договір");


    $pdf->SetFontSize(8);
    $x = 10;
    $y += 8;
    tableLine($pdf, $x, $y);
    tableText($pdf, $x, $y, "№", "Арт.", "Товар", "Кількість", "Ціна", "Сума");


    // Выбираем товары заказа
    if ($order && $purchases = $goodgin->orders->get_purchases(array('order_id' => $order->id))) {

        $subtotal = 0;
        $purchases_count = 0;

        // Покупки
        $products_ids = array();
        $variants_ids = array();

        foreach ($purchases as $purchase) {
            $products_ids[] = $purchase->product_id;
            $variants_ids[] = $purchase->variant_id;
        }

        $products = $goodgin->products->get_products(array('id' => $products_ids));

        $variants = $goodgin->products->get_variants(array('product_id' => $products_ids));
        foreach ($variants as $variant) {
            if (!empty($products[$variant->product_id])) {
                $products[$variant->product_id]->variants[] = $variant;
            }
        }


        foreach ($purchases as &$purchase) {
            if (!empty($products[$purchase->product_id])) {
                $purchase->product = $products[$purchase->product_id];
            }

            if (!empty($variants[$purchase->variant_id])) {
                $purchase->variant = $variants[$purchase->variant_id];
            }

            // Вычисляем скидку %
            $purchase->price = $purchase->price - ($purchase->price * ($order->discount / 100));

            // Добавляем наценку
            $purchase->price = ($purchase->price / ((100 - $tax) / 100));

            $subtotal += $purchase->price * $purchase->amount;
            $purchases_count += $purchase->amount;
        }
    } else {
        $purchases = array();
    }

    // Если есть оплата за доставку
    if (!$order->separate_delivery and $order->delivery_price > 0) {
        $product = new stdClass();
        $product->product_name = 'Доставка у Вiдлення/Поштамат';
        $product->variant_name = ' ' . $delivery_method->name;
        $product->sku = '';
        $product->amount = 1;
        $product->price = $order->delivery_price;
        $purchases[] = $product;
    }

    $product_count = 0;
    foreach ($purchases as $purch) {
        $item_name = $purch->product_name . ' ' . $purch->variant_name;
        $item_name = mb_strimwidth($item_name, 0, 80);
        $product_count++;
        $y += 8;
        tableLine($pdf, $x, $y);
        tableText(
            $pdf,
            $x,
            $y,
            $product_count,
            "$purch->sku",
            "$item_name",
            "$purch->amount",
            $goodgin->money->price_format($purch->price, 2),
            $goodgin->money->price_format($purch->price * $purch->amount, 2)
        );
    }

    // Сумма скидки
    if (!empty($order->coupon_discount) and $order->coupon_discount > 0) {
        $y += 12;
        $pdf->SetXY($x + 90, $y);
        $pdf->SetFontSize(12);
        $pdf->Write(5, 'Нельзя применять купоны при оплате на счет');
    }

    // Сумма платежа
    $total_price_txt = $payment_amount . ' ' . $banknote;
    $y += 12;
    $pdf->SetXY($x + 135, $y);
    $pdf->SetFontSize(12);
    $pdf->Write(5, 'Разом:  ');
    $pdf->Write(5, $total_price_txt);

    $y += 15;
    $pdf->SetXY($x, $y);
    $pdf->SetFontSize(10);
    $pdf->Write(5, "Всього найменувань  $product_count, на суму " . $total_price_txt);

    if ($form_type == "invoice") {
        $y += 5;
        textfield($pdf, $x + 130, $y, 60, '', 'Виписав(ла)');
    } elseif ($form_type == "vidatkova") {
        $pdf->Line($x, $y + 7, 200, $y + 7);
        $y += 15;
        textfield($pdf, $x, $y, 60, '', 'Відвантажив(ла)');
        textfield($pdf, $x + 130, $y, 60, '', 'Отримав(ла)');
    }

    if ($form_type == "invoice") {
        $file_name = "Order N$order->id " . date("d.m.Y", $date) . '.pdf';
    } elseif ($form_type == "vidatkova") {
        $file_name = "vidatkova N$order->id " . date("d.m.Y", $date) . '.pdf';
    }

    //Output the document
    $pdf->Output($file_name, 'I');
}



function textfield($pdf, $x, $y, $width, $text, $undertext)
{
    $pdf->SetXY($x, $y);
    $pdf->SetLineStyle(array('dash' => 0));
    $pdf->SetFontSize(9);
    $pdf->Write(5, $text);
    $pdf->Line($x + 1, $y + 5, $x + $width, $y + 5);
    $pdf->SetXY($x, $y + 4);
    $pdf->SetFontSize(7);
    $pdf->Write(5, "$undertext");
}


function tableLine($pdf, $x, $y)
{
    $pdf->SetXY($x, $y);
    $pdf->Line($x, $y, 200, $y);
    $pdf->Line($x, $y, $x, $y + 8);
    $pdf->Line($x + 8, $y, $x + 8, $y + 8);
    $pdf->Line($x + 22, $y, $x + 22, $y + 8);
    $pdf->Line($x + 140, $y, $x + 140, $y + 8);
    $pdf->Line($x + 155, $y, $x + 155, $y + 8);
    $pdf->Line($x + 172, $y, $x + 172, $y + 8);
    $pdf->Line($x + 190, $y, $x + 190, $y + 8);
    $pdf->Line($x, $y + 8, 200, $y + 8);
}


function tableText($pdf, $x, $y, $n, $art, $name, $count, $price, $amount)
{
    $x += 1;
    $y += 2;
    $pdf->SetXY($x, $y);
    $pdf->Write(5, "$n");
    $pdf->SetXY($x + 8, $y);
    $pdf->Write(5, "$art");
    $pdf->SetXY($x + 21, $y);
    $pdf->Write(5, "$name");
    $pdf->SetXY($x + 139, $y);
    $pdf->Write(5, "$count");
    $pdf->SetXY($x + 155, $y);
    $pdf->Write(5, "$price");
    $pdf->SetXY($x + 172, $y);
    $pdf->Write(5, "$amount");
}


function err($msg)
{
    header($_SERVER['SERVER_PROTOCOL'] . ' 400 Bad Request', true, 400);
    //mail("test@test", "interkassa: $msg", $msg);
    die($msg);
}
