<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::table('members', function(Blueprint $t){ $t->text('bio')->nullable(); foreach(['photo_path','facebook_url','github_url','linkedin_url'] as $f) $t->string($f,2048)->nullable(); }); }
 public function down(): void { Schema::table('members',fn(Blueprint $t)=>$t->dropColumn(['bio','photo_path','facebook_url','github_url','linkedin_url'])); }
};
