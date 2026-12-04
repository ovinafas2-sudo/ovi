# Booking System

```bash
composer dump-autoload # once
composer test
```

### Money Object
```php
require __DIR__."/vendor/autoload.php";
    use Booking\Domain\Money;
    $m1 = Money::of(1000 , "Rial");
    $m2=  Money::of(1000 , "Usd");

    try{
        $result =  $m1->add($m2)->amount();
    }catch(Exception $e){
        echo $e->getMessage();
    }
```    


## TimeSlot 

working hours:
0 => 9:00 - 13:00  (visit 30 Minutes)

TimeSlot
9:00 - 9:30, 9:30-10:00, 10:00-10:30, 10:30-11:00, 11:00-11-30, 11:30-12 , 12:00-12:30, 12:30-13:00


start: 10:00
end: 10:30