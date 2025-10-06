<?php

namespace App\DataFixtures;

use App\Entity\Amenity;
use App\Entity\Hotel;
use App\Entity\Room;
use App\Entity\RoomType;
use App\Entity\RatePlan;
use App\Entity\Booking;
use App\Entity\Status;
use App\Entity\User;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Faker\Factory;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('es_ES');

        // Statuses
        $statusConfirmed = new Status();
        $statusConfirmed->setName('confirmada');
        $manager->persist($statusConfirmed);

        $statusPending = new Status();
        $statusPending->setName('pendiente');
        $manager->persist($statusPending);

        $statusCancelled = new Status();
        $statusCancelled->setName('cancelada');
        $manager->persist($statusCancelled);

        $statusFinished = new Status();
        $statusFinished->setName('finalizada');
        $manager->persist($statusFinished);

        // Room types
        $rtSingle = new RoomType();
        $rtSingle->setName('Individual');
        $manager->persist($rtSingle);

        $rtDouble = new RoomType();
        $rtDouble->setName('Doble');
        $manager->persist($rtDouble);

        $rtSuite = new RoomType();
        $rtSuite->setName('Suite');
        $manager->persist($rtSuite);

        // Amenities
        $spa = (new Amenity())->setName('Spa');
        $pool = (new Amenity())->setName('Piscina');
        $gym = (new Amenity())->setName('Gimnasio');
        $restaurant = (new Amenity())->setName('Restaurante');
        $manager->persist($spa);
        $manager->persist($pool);
        $manager->persist($gym);
        $manager->persist($restaurant);

        for ($h = 0; $h < 10; $h++) {
            $hotel = new Hotel();
            $hotel->setName($faker->company . ' Hotel');
            $hotel->setSlug('hotel-' . $h . '-' . strtolower(str_replace(' ', '-', $faker->word)));
            $hotel->setDescription($faker->paragraph);
            $hotel->setCity($faker->city);
            $hotel->setCountry('España');
            $hotel->setStarRating($faker->numberBetween(3, 5));
            $hotel->setCreatedAt(new \DateTimeImmutable());
            $hotel->addAmenity($spa);
            if ($h % 2 === 0) $hotel->addAmenity($pool);
            $manager->persist($hotel);

            // rooms
            for ($r = 1; $r <= 3; $r++) {
                $room = new Room();
                $room->setHotel($hotel);
                $room->setCode($h . 'R' . $r);
                $room->setDescription($faker->sentence);
                // assign a room type
                $rt = ($r === 1) ? $rtSingle : (($r === 2) ? $rtDouble : $rtSuite);
                $room->setRoomType($rt);
                $room->setCapacity($rt === $rtSingle ? 1 : 2);
                $manager->persist($room);

                // rateplan for this room
                $rp = new RatePlan();
                $rp->setRoom($room);
                $rp->setName('Standard');
                $rp->setPrice(number_format($faker->randomFloat(2, 50, 250), 2, '.', ''));
                $rp->setCurrency('EUR');
                $manager->persist($rp);
            }
        }

        // create a demo user
        $user = new User();
        $user->setEmail('demo@descansaya.cat');
        $user->setName('Demo User');
        $user->setRoles(['ROLE_USER']);
        $hashed = $this->hasher->hashPassword($user, 'password');
        $user->setPassword($hashed);
        $user->setCreatedAt(new \DateTimeImmutable());
        $user->setUpdatedAt(new \DateTimeImmutable());
        $manager->persist($user);

        // create a sample booking for the first hotel/first room
        $firstHotel = $manager->getRepository(Hotel::class)->findOneBy([]);
        $firstRoom = $firstHotel->getRooms()->first();
        $firstRatePlan = $firstRoom->getRatePlans()->first();

        $booking = new Booking();
        $booking->setUser($user);
        $booking->setHotel($firstHotel);
        $booking->setRoom($firstRoom);
        $booking->setRatePlan($firstRatePlan);
        $booking->setCheckin(new \DateTime('tomorrow'));
        $booking->setCheckout((new \DateTime('tomorrow'))->modify('+2 days'));
        $booking->setNights(2);
        $booking->setTotalPrice($firstRatePlan->getPrice() * 2);
        $booking->setCurrency('EUR');
        $booking->setStatus($statusConfirmed);
        $booking->setCreatedAt(new \DateTimeImmutable());
        $booking->setUpdatedAt(new \DateTimeImmutable());
        $manager->persist($booking);

        $manager->flush();
    }
}
