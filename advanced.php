<?php
declare(strict_types=1);

class Card {
  private string $suit;
  private string $rank;
  private int $value;

  public function __construct(string $suit, string $rank, int $value) {
    $this->suit = $suit;
    $this->rank = $rank;
    $this->value = $value;
  }

  public function getValue(): int {
    return $this->value;
  }

  public function display(): string {
    return "{$this->suit}の{$this->rank}";
  }

}

class Player {
  private string $name;
  private array $deck;
  private array $wonCards = [];

  public function __construct(string $name, array $deck){
    $this->name = $name;
    $this->deck = $deck;
  }

  public function hasCards(): bool {
    return !empty($this->deck);
  }

  public function playCard(): Card {
    return array_shift($this->deck);
  }

  public function receiveCards(Card ...$cards): void{
    foreach($cards as $card) {
      $this->wonCards[] = $card;
    }
  }

  public function getWonCount(): int {
    return count($this->wonCards);
  }

  public function getName(): string{
    return $this->name;
  }
}

class Game {
  private Player $player1;
  private Player $player2;
  
  public function __construct(Player $player1, Player $player2) {
    $this->player1 = $player1;
    $this->player2 = $player2;
  }

  public function start(): void {
  echo "戦争を開始します。" . PHP_EOL;
    fgets(STDIN);

    echo "カードが配られました。" . PHP_EOL;
    fgets(STDIN);

    while ($this->player1->hasCards() && $this->player2->hasCards()) {
        echo "戦争！" . PHP_EOL;
        fgets(STDIN);

        $card1 = $this->player1->playCard();
        $card2 = $this->player2->playCard();

        echo "{$this->player1->getName()}のカードは {$card1->display()} です。" . PHP_EOL;
        fgets(STDIN);

        echo "{$this->player2->getName()}のカードは {$card2->display()} です。" . PHP_EOL;
        fgets(STDIN);

        if ($card1->getValue() === $card2->getValue()) {
            echo "引き分けです。" . PHP_EOL;
        } elseif ($card1->getValue() > $card2->getValue()) {
            echo "{$this->player1->getName()}が勝ちました。{$this->player1->getName()}はカードを2枚もらいました。" . PHP_EOL;
            $this->player1->receiveCards($card1, $card2);
        } else {
            echo "{$this->player2->getName()}が勝ちました。{$this->player2->getName()}はカードを２枚もらいました。" . PHP_EOL;
            $this->player2->receiveCards($card1, $card2);
        }
    }
    $this->finish();
  }
  public function finish(): void {
  
  echo "{$this->player1->getName()} の手札の枚数は {$this->player1->getWonCount()}枚です。{$this->player2->getName()} の手札の枚数は {$this->player2->getWonCount()}枚です。" . PHP_EOL;

  if($this->player1->getWonCount() === $this->player2->getWonCount()){
    echo "引き分けです。". PHP_EOL;
  }elseif($this->player1->getWonCount() > $this->player2->getWonCount()){
    echo "プレイヤー1が1位、プレイヤー2が2位です。". PHP_EOL;
  }else{
    echo "プレイヤー2が1位、プレイヤー1が2位です。". PHP_EOL;
  }

  echo "戦争を終了します。" . PHP_EOL;
  }
}
/* ========= main ========= */

// 山札生成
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
    foreach ($ranks as $rank => $value) {
        $deck[] = new Card($suit, (string)$rank, $value);
    }
}

shuffle($deck);
[$deck1, $deck2] = array_chunk($deck, 26);

$player1 = new Player("プレイヤー1", $deck1);
$player2 = new Player("プレイヤー2", $deck2);

$game = new Game($player1, $player2);
$game->start();

?>