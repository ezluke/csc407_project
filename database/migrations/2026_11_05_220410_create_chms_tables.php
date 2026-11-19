
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->increments('Household_ID');
            $table->string('Household_Name')->nullable();
            $table->string('Address_Line_1')->nullable();
            $table->string('City')->nullable();
            $table->string('State')->nullable();
            $table->string('Zip_Code')->nullable();
            $table->string('Home_Phone')->nullable();
        });

        Schema::create('contacts', function (Blueprint $table) {
            $table->increments('Contact_ID');
            $table->string('Last_Name')->nullable();
            $table->string('First_Name')->nullable();
            $table->dateTime('Date_of_Birth')->nullable();
            $table->string('Gender')->nullable();
            $table->string('Marital_Status')->nullable();
            $table->string('Contact_Status')->nullable();
            $table->unsignedInteger('Household_ID')->nullable();
            $table->string('Household_Position')->nullable();
            $table->unsignedInteger('Donor_ID')->nullable();
            $table->string('Email_address')->nullable();
            $table->string('Mobile_Phone')->nullable();
        });

        Schema::create('events', function (Blueprint $table) {
            $table->increments('Event_ID');
            $table->string('Event_Title')->nullable();
            $table->text('Event_Description')->nullable();
            $table->dateTime('Event_Start_Date')->nullable();
            $table->dateTime('Event_End_Date')->nullable();
        });

        Schema::create('event_participants', function (Blueprint $table) {
            $table->increments('Event_Participant_ID');
            $table->unsignedInteger('Event_ID')->nullable();
            $table->unsignedInteger('Contact_ID')->nullable();
        });

        Schema::create('donations', function (Blueprint $table) {
            $table->increments('Donation_ID');
            $table->unsignedInteger('Donor_ID')->nullable();
            $table->decimal('Donation_Amount', 12, 2)->nullable();
            $table->dateTime('Donation_Date')->nullable();
        });

        Schema::create('forms', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('class')->nullable();
            $table->boolean('termsAndConditions')->nullable();
        });

        Schema::create('locations408', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name')->nullable();
            $table->text('description')->nullable();
            $table->double('lat')->nullable();
            $table->double('lon')->nullable();
            $table->boolean('permanent')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('locations408');
        Schema::dropIfExists('forms');
        Schema::dropIfExists('donations');
        Schema::dropIfExists('event_participants');
        Schema::dropIfExists('events');
        Schema::dropIfExists('contacts');
        Schema::dropIfExists('households');
    }
};
