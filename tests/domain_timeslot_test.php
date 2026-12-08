<?php

use Booking\Domain\TimeSlot;

test("test can create start of timeslot with from() method", function() {
    $slot = TimeSlot::from('10:00', '10:30');
    assert_same('10:00', $slot->start(), "start time slot");
});

test("test can create end of timeslot with from() method", function() {
    $slot = TimeSlot::from('10:00', '10:30');
    // assert_same('10:00', $slot->end(), "end time slot");
    assert_same('10:30', $slot->end(), "end time slot");
});

test("test format of time slot", function () {
    $slot = TimeSlot::from('10:00', '10:30');
    assert_same('10:00-10:30', $slot->format(), "time slot correct format");
});

test("test get duration of time slot time slot per minute", function () {
    $slot = TimeSlot::from('10:00', '10:30');
    assert_same(30, $slot->durationMinutes(), "get duration of time slot per minute");
});

test("test if start or end regex not valid", function () {
    assert_throws(fn() => TimeSlot::from('ali', '10:30'), InvalidArgumentException::class, "Invalid start time regex");
    assert_throws(fn() => TimeSlot::from('10:00', 'ali'), InvalidArgumentException::class, "Invalid start time regex");
});

test("test invalid from arguments rules", function () {
    assert_throws(fn() => TimeSlot::from('10:30', '10:00'), InvalidArgumentException::class, "Invalid start time regex");
    assert_throws(fn() => TimeSlot::from('10:00', '10:00'), InvalidArgumentException::class, "Invalid start time regex");
    assert_throws(fn() => TimeSlot::from('25:00', '26:30'), InvalidArgumentException::class, "Invalid start time regex");
    assert_throws(fn() => TimeSlot::from('10:60', '11:00'), InvalidArgumentException::class, "Invalid start time regex");
});

test("test for overlap mini", function() {
    $a = TimeSlot::from('10:00', '10:30');
    $b = TimeSlot::from('10:15', '10:45');
    
    assert_same(true, $a->overlaps($b), "15 minutes overlaps");
    assert_same(true, $a->overlaps(TimeSlot::from('10:25', '10:35')), "5 minutes overlaps");    
});

test("test for edge overlaps", function () {
    $a = TimeSlot::from('10:00', '10:30');
    assert_same(false, $a->overlaps(TimeSlot::from('10:30', '11:00')), "overlap with start");
    assert_same(false, $a->overlaps(TimeSlot::from('9:30', '10:00')), "overlap with end");
    assert_same(false, $a->overlaps(TimeSlot::from('11:30', '12:00')), "completely separate");
});

test("test overlaps when one timelaps is under another", function() {
    $a = TimeSlot::from('10:00', '10:30');
    assert_same(true, $a->overlaps(TimeSlot::from('9:00', '11:00')), "bigger than ");
    assert_same(true, $a->overlaps(TimeSlot::from('10:10', '10:20')), "smaller than");
    assert_same(true, $a->overlaps(TimeSlot::from('10:00', '10:30')), "with himself");
});

test("test contains time slot", function () {
    $a = TimeSlot::from('9:00', '13:00');
    assert_same(true, $a->contains(TimeSlot::from('10:00', '10:30')), 'timeslot inside shift');
    assert_same(false, $a->contains(TimeSlot::from('12:45', '13:15')), 'timeslot after end of shift');
    assert_same(false, $a->contains(TimeSlot::from('8:45', '9:15')), 'timeslot before start of shift');
    assert_same(false, $a->contains(TimeSlot::from('13:00', '13:30')), 'timeslot before start of shift');
});