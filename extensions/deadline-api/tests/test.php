<?php
declare(strict_types=1);
require __DIR__.'/../deadlines.php';
$tests=0;
function check(bool $value,string $message):void {global $tests;if(!$value) throw new RuntimeException($message);$tests++;}
function invalid(callable $call):void {try{$call();}catch(InvalidArgumentException){check(true,'invalid rejected');return;}throw new RuntimeException('Invalid input accepted');}
$r=findDeadlines(demoDeadlines(),'2027-01-01');
check($r['count']===5 && $r['demo_only']===true,'all examples');
check($r['deadlines'][0]['status']==='closed' && $r['deadlines'][0]['days_remaining']===-12,'closed math');
check(findDeadlines(demoDeadlines(),'2027-01-01','','today')['count']===1,'today match');
check(findDeadlines(demoDeadlines(),'2027-01-01','','upcoming')['count']===3,'upcoming match');
check(findDeadlines(demoDeadlines(),'2027-01-01','northbridge')['count']===2,'case insensitive filter');
check(findDeadlines(demoDeadlines(),'2027-01-01','computing')['count']===2,'program filter');
check(findDeadlines(demoDeadlines(),'2027-01-01','xxxx')['count']===0,'no results');
check(parseDay('2028-02-29')->format('Y-m-d')==='2028-02-29','leap date');
invalid(fn()=>parseDay('2027-02-29'));invalid(fn()=>parseDay('2027-1-01'));invalid(fn()=>findDeadlines(demoDeadlines(),'2027-01-01','','invalid'));invalid(fn()=>stringParameter(['q'=>[]],'q',''));invalid(fn()=>findDeadlines(demoDeadlines(),'2027-01-01',str_repeat('x',101)));
echo "$tests PHP assertions passed\n";
