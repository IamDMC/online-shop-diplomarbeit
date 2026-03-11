<?php
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App{
/**
 * App\Adress
 *
 * @property int $id
 * @property string $streetname
 * @property int $housenumber
 * @property string|null $floor
 * @property int|null $door
 * @property int $plz
 * @property string $city
 * @property string $country
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Adress whereCity($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Adress whereCountry($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Adress whereDoor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Adress whereFloor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Adress whereHousenumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Adress whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Adress wherePlz($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Adress whereStreetname($value)
 */
	class Adress extends \Eloquent {}
}

namespace App{
/**
 * App\Contact
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string $phone
 * @property string $question
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Contact whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Contact whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Contact whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Contact wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Contact whereQuestion($value)
 */
	class Contact extends \Eloquent {}
}

namespace App{
/**
 * App\Customer
 *
 * @property int $id
 * @property string $lastname
 * @property string $firstname
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Customer whereFirstname($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Customer whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Customer whereLastname($value)
 */
	class Customer extends \Eloquent {}
}

namespace App{
/**
 * App\Order
 *
 */
	class Order extends \Eloquent {}
}

namespace App{
/**
 * App\Product
 *
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $color
 * @property string $category
 * @property string $size
 * @property float $price
 * @property string $pic_name
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Product whereCategory($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Product whereColor($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Product whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Product whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Product whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Product wherePicName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Product wherePrice($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\Product whereSize($value)
 */
	class Product extends \Eloquent {}
}

namespace App{
/**
 * App\User
 *
 * @property int $id
 * @property string $email
 * @property string $password
 * @property string|null $remember_token
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection|\Illuminate\Notifications\DatabaseNotification[] $notifications
 * @method static \Illuminate\Database\Eloquent\Builder|\App\User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|\App\User whereRememberToken($value)
 */
	class User extends \Eloquent {}
}

