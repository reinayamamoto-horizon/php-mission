<?php
echo "戦争を開始します。" . PHP_EOL;


$ranks = [
    "2" => 2,
    "3" => 3,
    "4" => 4,
    "5" => 5,
    "6" => 6,
    "7" => 7,
    "8" => 8,
    "9" => 9,
    "10" => 10,
    "J" => 11,
    "Q" => 12,
    "K" => 13,
    "A" => 14
];
$suits = ["♣", "♦", "♥", "♠"];

$deck = [];
foreach ($suits as $suit) {
    foreach ($ranks as $label => $value) {
        $deck[] = [
            "suit"  => $suit,
            "rank"  => $label, // 表示用
            "value" => $value  // 数値判定用
        ];
    }
}

shuffle($deck);
[$player1Deck, $player2Deck] = array_chunk($deck, 26);

echo "カードが配られました" . PHP_EOL;
echo "戦争！" . PHP_EOL;

$card1 = array_shift($player1Deck);
$card2 = array_shift($player2Deck);


echo "プレイヤー1のカードは: {$card1['suit']}の{$card1['rank']}" . PHP_EOL;
echo "プレイヤー2のカードは: {$card2['suit']}の{$card2['rank']}" . PHP_EOL;

if($card1["value"] == $card2["value"]){
    echo "引き分けです" . PHP_EOL;
}elseif($card1["value"] > $card2["value"]){
    echo "プレイヤー1が勝ちました。" . PHP_EOL;
}else{
    echo "プレイヤー2が勝ちました。" . PHP_EOL;
}
?>