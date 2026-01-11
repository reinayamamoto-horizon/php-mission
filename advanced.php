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

  public function __toString(): string {
    return $this->display();
  }

}

class Player {
  private string $name;
  private array $deck = [];
  private array $wonCards = [];

  public function __construct(string $name){
    $this->name = $name;
  }

  public function getName(): string {
    return $this->name;
  }

  public function setDeck(array $deck): void {
    $this->deck = $deck;
  } 

  public function drawCard(): ?Card {
    return array_shift($this->deck);
  }

  public function addWonCards(array $cards): void {
    $this->wonCards = array_merge($this->wonCards, $cards);
  }

  public function hasCards(): bool {
    return !empty($this->deck);
  }

  public function getWonCount(): int {
    return count($this->wonCards);
  }

}

class Game {
  private array $players = [];
  private array $deck = [];

  public function start(): void {
    echo "戦争を開始します。" . PHP_EOL;
    fgets(STDIN);

    $playerCount = $this->askPlayerCount();
    $this -> createPlayers($playerCount);
    $this -> createDeck();
    $this -> dealCards();

    echo "カードが配られました。" . PHP_EOL;
    fgets(STDIN);
    $this->battle();
    $this->showResult();

    echo "戦争を終了します。" . PHP_EOL;
  }
  private function askPlayerCount(): int {
    do {
      echo "プレイヤーの人数を入力してください（2~5）:". PHP_EOL;
      $count = (int) trim(fgets(STDIN));
    } while ($count < 2 || $count > 5);
    return $count;
  }
  private function createPlayers(int $count): void {
      for ($i = 1; $i <= $count; $i++) {
          echo "プレイヤー{$i}の名前を入力してください: ";
          $name = trim(fgets(STDIN));
          $this->players[] = new Player($name);
      }
  }

  private function createDeck(): void {
      $ranks = [
          '2'=>2,'3'=>3,'4'=>4,'5'=>5,'6'=>6,
          '7'=>7,'8'=>8,'9'=>9,'10'=>10,
          'J'=>11,'Q'=>12,'K'=>13,'A'=>14
      ];
      $suits = ["スペード","ダイヤ","ハート","クローバー"];

      foreach ($suits as $suit) {
          foreach ($ranks as $rank => $value) {
              $this->deck[] = new Card($suit, (string)$rank, $value);
          }
      }

      shuffle($this->deck);
  }

  private function dealCards(): void {
      $chunkSize = (int) ceil(count($this->deck) / count($this->players));
      $chunks = array_chunk($this->deck, $chunkSize);
      foreach ($this->players as $i => $player) {
          $player->setDeck($chunks[$i] ?? []);
      }
  }
   private function battle(): void {
        while ($this->allPlayersHaveCards()) {
            echo "戦争！" . PHP_EOL;
            fgets(STDIN);

            $cards = [];
            foreach ($this->players as $player) {
                $card = $player->drawCard();
                $cards[] = [$player, $card];
                echo "{$player->getName()}のカードは{$card}です。" . PHP_EOL;
            }

            $winner = $this->decideWinner($cards);
            $winner->addWonCards(array_column($cards, 1));

            echo "{$winner->getName()}が勝ちました。" . PHP_EOL;
            fgets(STDIN);
        }
    }

    private function allPlayersHaveCards(): bool {
        foreach ($this->players as $player) {
            if (!$player->hasCards()) {
                return false;
            }
        }
        return true;
    }

    private function decideWinner(array $cards): Player {
        usort($cards, fn($a, $b) => $b[1]->getValue() <=> $a[1]->getValue());
        return $cards[0][0];
    }

    private function showResult(): void {
        usort($this->players, fn($a, $b) => $b->getWonCount() <=> $a->getWonCount());

        foreach ($this->players as $i => $player) {
            echo ($i+1) . "位: {$player->getName()} ({$player->getWonCount()}枚)" . PHP_EOL;
        }
    }
}
/* ========= main ========= */

$game = new Game();
$game->start();

?>