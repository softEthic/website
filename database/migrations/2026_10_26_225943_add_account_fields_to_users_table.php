<?php

use App\Enums\AccountStatus;
use App\Enums\VerificationStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * New accounts start pending verification. Accounts that already exist
     * (organizers created before registration existed) become active and
     * verified, and get first/last names split from `name`.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable()->after('name');
            $table->string('last_name')->nullable()->after('first_name');
            $table->string('phone', 32)->nullable();
            $table->string('address', 500)->nullable();
            $table->string('account_status')->default(AccountStatus::Pending->value)->index();
            $table->string('verification_status')->default(VerificationStatus::PendingVerification->value)->index();
            $table->timestamp('verified_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->string('locale', 5)->nullable();
            $table->string('avatar_path')->nullable();
            $table->text('bio')->nullable();
            $table->string('linkedin_url', 2048)->nullable();
            $table->string('portfolio_url', 2048)->nullable();
            $table->boolean('is_listed_in_roster')->default(true);
            $table->timestamp('slack_invited_at')->nullable();
            $table->timestamp('last_active_at')->nullable()->index();
            $table->json('notification_preferences')->nullable();
        });

        DB::table('users')->orderBy('id')->chunkById(100, function ($users): void {
            foreach ($users as $user) {
                $parts = preg_split('/\s+/', trim((string) $user->name), 2) ?: [];

                DB::table('users')->where('id', $user->id)->update([
                    'first_name' => $parts[0] ?? null,
                    'last_name' => $parts[1] ?? null,
                    'account_status' => AccountStatus::Active->value,
                    'verification_status' => VerificationStatus::VerifiedManual->value,
                    'verified_at' => $user->created_at,
                ]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('verified_by');
            $table->dropIndex(['account_status']);
            $table->dropIndex(['verification_status']);
            $table->dropIndex(['last_active_at']);
            $table->dropColumn([
                'first_name', 'last_name', 'phone', 'address', 'account_status', 'verification_status',
                'verified_at', 'rejection_reason', 'locale', 'avatar_path', 'bio', 'linkedin_url',
                'portfolio_url', 'is_listed_in_roster', 'slack_invited_at', 'last_active_at', 'notification_preferences',
            ]);
        });
    }
};
