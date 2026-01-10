<?php
echo "戦争を開始します。" . PHP_EOL;
fgets(STDIN); 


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
$suits = ["スペード", "ダイヤ", "ハート", "クローバー"];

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
fgets(STDIN); 

$player1WonCards = [];
$player2WonCards = [];

while (!empty($player1Deck) && !empty($player2Deck)) {

    echo "戦争！" . PHP_EOL;
    fgets(STDIN); 

    $card1 = array_shift($player1Deck);
    $card2 = array_shift($player2Deck);


    echo "プレイヤー1のカードは: {$card1['suit']}の{$card1['rank']}です。" . PHP_EOL;
    fgets(STDIN); 

    echo "プレイヤー2のカードは: {$card2['suit']}の{$card2['rank']}です。" . PHP_EOL;
    fgets(STDIN); 

    if($card1["value"] == $card2["value"]){
        echo "引き分けです" . PHP_EOL;

    }elseif($card1["value"] > $card2["value"]){
        echo "プレイヤー1が勝ちました。プレイヤー1はカードを2枚もらいました。" . PHP_EOL;
        $player1WonCards[] = $card1;
        $player1WonCards[] = $card2;

    }else{
        echo "プレイヤー2が勝ちました。プレイヤー2はカードを2枚もらいました。" . PHP_EOL;
        $player2WonCards[] = $card1;
        $player2WonCards[] = $card2;

    }
}

// ゲーム終了
if(empty($player1Deck)){
    echo "プレイヤー1の手札がなくなりました。" . PHP_EOL;
}
if(empty($player2Deck)){
    echo "プレイヤー2の手札がなくなりました。" . PHP_EOL;
}

$p1Count = count($player1WonCards);
$p2Count = count($player2WonCards);

echo "プレイヤー1の手札の枚数は{$p1Count}枚です。プレイヤー2の手札の枚数は{$p2Count}枚です。" . PHP_EOL;

if($p1Count > $p2Count) {
    echo "プレイヤー1が1位、プレイヤー2が2位です。" . PHP_EOL;
}elseif($p1Count< $p2Count){
    echo "プレイヤー2が1位、プレイヤー1が2位です。" . PHP_EOL;
}else{
    echo "引き分けです。" . PHP_EOL;
}

fgets(STDIN); 
echo "戦争を終了します。" . PHP_EOL;

?>