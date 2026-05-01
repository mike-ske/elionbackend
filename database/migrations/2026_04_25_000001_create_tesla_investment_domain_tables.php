<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $this->ensureUsersColumns();
        $this->createOrUpdateInvestmentPlansTable();
        $this->createOrUpdateInvestmentsTable();
        $this->createOrUpdateTradesTable();
        $this->createOrUpdateWatchlistItemsTable();
        $this->createOrUpdateMarketAlertsTable();
        $this->createOrUpdateBankDetailsTable();
        $this->createOrUpdateUploadRecordsTable();
        $this->createOrUpdateCryptoDepositsTable();
        $this->createOrUpdateWalletTransactionsTable();
        $this->createOrUpdateWithdrawalRequestsTable();

        // Seed only in non-testing environments to avoid migration ordering issues during tests
        if (!app()->environment('testing')) {
            $this->seedInvestmentPlans();
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('withdrawal_requests');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('crypto_deposits');
        Schema::dropIfExists('upload_records');
        Schema::dropIfExists('bank_details');
        Schema::dropIfExists('market_alerts');
        Schema::dropIfExists('watchlist_items');
        Schema::dropIfExists('trades');
        Schema::dropIfExists('investments');
        Schema::dropIfExists('investment_plans');
    }

    protected function ensureUsersColumns(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'wallet_balance')) {
                $table->decimal('wallet_balance', 16, 2)->default(0);
            }

            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable();
            }

            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->default('user');
            }

            if (!Schema::hasColumn('users', 'status')) {
                $table->string('status')->default('active');
            }

            if (!Schema::hasColumn('users', 'avatar_url')) {
                $table->string('avatar_url')->nullable();
            }

            if (!Schema::hasColumn('users', 'kyc_status')) {
                $table->string('kyc_status')->default('unverified');
            }

            if (!Schema::hasColumn('users', 'kyc_level')) {
                $table->string('kyc_level')->default('basic');
            }

            if (!Schema::hasColumn('users', 'country')) {
                $table->string('country')->nullable();
            }

            if (!Schema::hasColumn('users', 'timezone')) {
                $table->string('timezone')->nullable();
            }
        });
    }

    protected function createOrUpdateInvestmentPlansTable(): void
    {
        if (!Schema::hasTable('investment_plans')) {
            Schema::create('investment_plans', function (Blueprint $table) {
                $table->id();
                $table->string('code')->unique();
                $table->string('slug')->unique();
                $table->string('name');
                $table->string('subtitle')->nullable();
                $table->text('description')->nullable();
                $table->unsignedInteger('duration_days')->default(30);
                $table->decimal('min_amount', 16, 2)->default(0);
                $table->decimal('max_amount', 16, 2)->nullable();
                $table->decimal('roi_percent', 8, 2)->default(0);
                $table->decimal('daily_profit_percent', 8, 2)->default(0);
                $table->boolean('featured')->default(false);
                $table->boolean('active')->default(true);
                $table->string('risk_level')->default('medium');
                $table->string('category')->default('tesla');
                $table->string('icon')->nullable();
                $table->string('banner_url')->nullable();
                $table->unsignedInteger('order_index')->default(0);
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
        } else {
            Schema::table('investment_plans', function (Blueprint $table) {
                if (!Schema::hasColumn('investment_plans', 'code')) {
                    $table->string('code')->nullable()->unique();
                }

                if (!Schema::hasColumn('investment_plans', 'slug')) {
                    $table->string('slug')->nullable()->unique();
                }

                if (!Schema::hasColumn('investment_plans', 'subtitle')) {
                    $table->string('subtitle')->nullable();
                }

                if (!Schema::hasColumn('investment_plans', 'duration_days')) {
                    $table->unsignedInteger('duration_days')->default(30);
                }

                if (!Schema::hasColumn('investment_plans', 'min_amount')) {
                    $table->decimal('min_amount', 16, 2)->default(0);
                }

                if (!Schema::hasColumn('investment_plans', 'max_amount')) {
                    $table->decimal('max_amount', 16, 2)->nullable();
                }

                if (!Schema::hasColumn('investment_plans', 'roi_percent')) {
                    $table->decimal('roi_percent', 8, 2)->default(0);
                }

                if (!Schema::hasColumn('investment_plans', 'daily_profit_percent')) {
                    $table->decimal('daily_profit_percent', 8, 2)->default(0);
                }

                if (!Schema::hasColumn('investment_plans', 'featured')) {
                    $table->boolean('featured')->default(false);
                }

                if (!Schema::hasColumn('investment_plans', 'active')) {
                    $table->boolean('active')->default(true);
                }

                if (!Schema::hasColumn('investment_plans', 'risk_level')) {
                    $table->string('risk_level')->default('medium');
                }

                if (!Schema::hasColumn('investment_plans', 'category')) {
                    $table->string('category')->default('tesla');
                }

                if (!Schema::hasColumn('investment_plans', 'icon')) {
                    $table->string('icon')->nullable();
                }

                if (!Schema::hasColumn('investment_plans', 'banner_url')) {
                    $table->string('banner_url')->nullable();
                }

                if (!Schema::hasColumn('investment_plans', 'order_index')) {
                    $table->unsignedInteger('order_index')->default(0);
                }

                if (!Schema::hasColumn('investment_plans', 'metadata')) {
                    $table->json('metadata')->nullable();
                }
            });
        }
    }

    protected function createOrUpdateInvestmentsTable(): void
    {
        if (!Schema::hasTable('investments')) {
            Schema::create('investments', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('investment_plan_id')->constrained('investment_plans')->cascadeOnDelete();
                $table->string('reference')->unique();
                $table->decimal('amount', 16, 2);
                $table->decimal('expected_return', 16, 2)->default(0);
                $table->decimal('profit', 16, 2)->default(0);
                $table->string('status')->default('pending');
                $table->timestamp('started_at')->nullable();
                $table->timestamp('matures_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->boolean('auto_reinvest')->default(false);
                $table->text('notes')->nullable();
                $table->json('plan_snapshot')->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('investments', function (Blueprint $table) {
            if (!Schema::hasColumn('investments', 'investment_plan_id')) {
                $table->foreignId('investment_plan_id')->nullable()->constrained('investment_plans')->nullOnDelete();
            }

            if (!Schema::hasColumn('investments', 'reference')) {
                $table->string('reference')->nullable()->unique();
            }

            if (!Schema::hasColumn('investments', 'amount')) {
                $table->decimal('amount', 16, 2)->default(0);
            }

            if (!Schema::hasColumn('investments', 'expected_return')) {
                $table->decimal('expected_return', 16, 2)->default(0);
            }

            if (!Schema::hasColumn('investments', 'profit')) {
                $table->decimal('profit', 16, 2)->default(0);
            }

            if (!Schema::hasColumn('investments', 'status')) {
                $table->string('status')->default('pending');
            }

            if (!Schema::hasColumn('investments', 'started_at')) {
                $table->timestamp('started_at')->nullable();
            }

            if (!Schema::hasColumn('investments', 'matures_at')) {
                $table->timestamp('matures_at')->nullable();
            }

            if (!Schema::hasColumn('investments', 'completed_at')) {
                $table->timestamp('completed_at')->nullable();
            }

            if (!Schema::hasColumn('investments', 'auto_reinvest')) {
                $table->boolean('auto_reinvest')->default(false);
            }

            if (!Schema::hasColumn('investments', 'notes')) {
                $table->text('notes')->nullable();
            }

            if (!Schema::hasColumn('investments', 'plan_snapshot')) {
                $table->json('plan_snapshot')->nullable();
            }
        });
    }

    protected function createOrUpdateTradesTable(): void
    {
        if (!Schema::hasTable('trades')) {
            Schema::create('trades', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('reference')->unique();
                $table->string('symbol');
                $table->string('side', 8)->default('buy');
                $table->string('status', 20)->default('open');
                $table->decimal('quantity', 20, 8)->default(0);
                $table->decimal('margin', 16, 2)->default(0);
                $table->decimal('leverage', 8, 2)->default(1);
                $table->decimal('entry_price', 20, 8);
                $table->decimal('current_price', 20, 8)->nullable();
                $table->decimal('close_price', 20, 8)->nullable();
                $table->decimal('take_profit', 20, 8)->nullable();
                $table->decimal('stop_loss', 20, 8)->nullable();
                $table->decimal('fees', 16, 2)->default(0);
                $table->decimal('pnl', 16, 2)->default(0);
                $table->timestamp('opened_at')->nullable();
                $table->timestamp('closed_at')->nullable();
                $table->text('notes')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
            return;
        }

        Schema::table('trades', function (Blueprint $table) {
            if (!Schema::hasColumn('trades', 'reference')) {
                $table->string('reference')->nullable()->unique();
            }

            if (!Schema::hasColumn('trades', 'symbol')) {
                $table->string('symbol')->nullable();
            }

            if (!Schema::hasColumn('trades', 'side')) {
                $table->string('side', 8)->default('buy');
            }

            if (!Schema::hasColumn('trades', 'status')) {
                $table->string('status', 20)->default('open');
            }

            if (!Schema::hasColumn('trades', 'quantity')) {
                $table->decimal('quantity', 20, 8)->default(0);
            }

            if (!Schema::hasColumn('trades', 'margin')) {
                $table->decimal('margin', 16, 2)->default(0);
            }

            if (!Schema::hasColumn('trades', 'leverage')) {
                $table->decimal('leverage', 8, 2)->default(1);
            }

            if (!Schema::hasColumn('trades', 'entry_price')) {
                $table->decimal('entry_price', 20, 8)->nullable();
            }

            if (!Schema::hasColumn('trades', 'current_price')) {
                $table->decimal('current_price', 20, 8)->nullable();
            }

            if (!Schema::hasColumn('trades', 'close_price')) {
                $table->decimal('close_price', 20, 8)->nullable();
            }

            if (!Schema::hasColumn('trades', 'take_profit')) {
                $table->decimal('take_profit', 20, 8)->nullable();
            }

            if (!Schema::hasColumn('trades', 'stop_loss')) {
                $table->decimal('stop_loss', 20, 8)->nullable();
            }

            if (!Schema::hasColumn('trades', 'fees')) {
                $table->decimal('fees', 16, 2)->default(0);
            }

            if (!Schema::hasColumn('trades', 'pnl')) {
                $table->decimal('pnl', 16, 2)->default(0);
            }

            if (!Schema::hasColumn('trades', 'opened_at')) {
                $table->timestamp('opened_at')->nullable();
            }

            if (!Schema::hasColumn('trades', 'closed_at')) {
                $table->timestamp('closed_at')->nullable();
            }

            if (!Schema::hasColumn('trades', 'notes')) {
                $table->text('notes')->nullable();
            }

            if (!Schema::hasColumn('trades', 'metadata')) {
                $table->json('metadata')->nullable();
            }
        });
    }

    protected function createOrUpdateWatchlistItemsTable(): void
    {
        if (!Schema::hasTable('watchlist_items')) {
            Schema::create('watchlist_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('symbol');
                $table->string('name')->nullable();
                $table->string('exchange')->nullable();
                $table->string('sector')->nullable();
                $table->text('notes')->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('metadata')->nullable();
                $table->timestamps();
                $table->unique(['user_id', 'symbol']);
            });
        }
    }

    protected function createOrUpdateMarketAlertsTable(): void
    {
        if (!Schema::hasTable('market_alerts')) {
            Schema::create('market_alerts', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('symbol');
                $table->string('alert_type')->default('above');
                $table->decimal('target_price', 20, 8)->nullable();
                $table->decimal('current_price', 20, 8)->nullable();
                $table->string('channel')->default('app');
                $table->string('status')->default('active');
                $table->timestamp('triggered_at')->nullable();
                $table->text('notes')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
        }
    }

    protected function createOrUpdateBankDetailsTable(): void
    {
        if (!Schema::hasTable('bank_details')) {
            Schema::create('bank_details', function (Blueprint $table) {
                $table->id();
                $table->string('bank_name')->nullable();
                $table->string('account_name')->nullable();
                $table->string('account_number')->nullable();
                $table->string('routing_number')->nullable();
                $table->string('iban')->nullable();
                $table->string('swift')->nullable();
                $table->string('crypto_wallet_address')->nullable();
                $table->string('crypto_network')->nullable();
                $table->text('instructions')->nullable();
                $table->boolean('is_active')->default(true);
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
        }
    }

    protected function createOrUpdateUploadRecordsTable(): void
    {
        if (!Schema::hasTable('upload_records')) {
            Schema::create('upload_records', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('type');
                $table->string('category')->default('general');
                $table->string('provider')->default('cloudinary');
                $table->string('public_id')->nullable();
                $table->string('path')->nullable();
                $table->string('url')->nullable();
                $table->string('mime_type')->nullable();
                $table->unsignedBigInteger('size')->nullable();
                $table->string('status')->default('pending');
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('reviewed_at')->nullable();
                $table->text('review_notes')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamps();
            });
        }
    }

    protected function createOrUpdateCryptoDepositsTable(): void
    {
        if (!Schema::hasTable('crypto_deposits')) {
            Schema::create('crypto_deposits', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->decimal('amount', 16, 2);
                $table->string('price_currency')->default('usd');
                $table->string('pay_currency')->default('btc');
                $table->string('payment_id')->nullable()->index();
                $table->string('payment_status')->default('waiting');
                $table->string('pay_address')->nullable();
                $table->decimal('pay_amount', 24, 8)->nullable();
                $table->decimal('pay_currency_rate', 24, 8)->nullable();
                $table->string('payment_url')->nullable();
                $table->string('order_id')->nullable()->unique();
                $table->text('description')->nullable();
                $table->string('ipn_callback_url')->nullable();
                $table->json('provider_payload')->nullable();
                $table->string('status')->default('pending');
                $table->timestamp('requested_at')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->text('admin_notes')->nullable();
                $table->timestamps();
            });
        }
    }

    protected function createOrUpdateWalletTransactionsTable(): void
    {
        if (!Schema::hasTable('wallet_transactions')) {
            Schema::create('wallet_transactions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('reference')->unique();
                $table->string('type');
                $table->string('category')->nullable();
                $table->string('status')->default('completed');
                $table->decimal('amount', 16, 2);
                $table->decimal('balance_before', 16, 2)->default(0);
                $table->decimal('balance_after', 16, 2)->default(0);
                $table->text('description')->nullable();
                $table->string('related_type')->nullable();
                $table->unsignedBigInteger('related_id')->nullable();
                $table->json('metadata')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();

                $table->index(['related_type', 'related_id']);
                $table->index(['user_id', 'type']);
            });
        }
    }

    protected function createOrUpdateWithdrawalRequestsTable(): void
    {
        if (!Schema::hasTable('withdrawal_requests')) {
            Schema::create('withdrawal_requests', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->decimal('amount', 16, 2);
                $table->string('method')->default('crypto');
                $table->string('destination')->nullable();
                $table->string('status')->default('pending');
                $table->string('reference')->unique();
                $table->text('notes')->nullable();
                $table->text('admin_notes')->nullable();
                $table->timestamp('requested_at')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamp('rejected_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->timestamps();
            });
        }
    }

    protected function seedInvestmentPlans(): void
    {
        if (!Schema::hasTable('investment_plans')) {
            return;
        }

        if (DB::table('investment_plans')->count() > 0) {
            return;
        }

        $now = now();

        $plans = [
            ['code' => 'TESLA-01', 'slug' => 'model-s-starter', 'name' => 'Model S Starter', 'subtitle' => 'Long-term entry plan', 'description' => 'A conservative Tesla-focused plan built for steady capital growth.', 'duration_days' => 30, 'min_amount' => 100, 'max_amount' => 999, 'roi_percent' => 8, 'daily_profit_percent' => 0.27, 'featured' => true, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'car-front', 'order_index' => 1],
            ['code' => 'TESLA-02', 'slug' => 'model-3-growth', 'name' => 'Model 3 Growth', 'subtitle' => 'Balanced exposure', 'description' => 'Balanced Tesla exposure with moderate ROI and lower risk.', 'duration_days' => 45, 'min_amount' => 250, 'max_amount' => 2499, 'roi_percent' => 12, 'daily_profit_percent' => 0.26, 'featured' => true, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'zap', 'order_index' => 2],
            ['code' => 'TESLA-03', 'slug' => 'model-x-elite', 'name' => 'Model X Elite', 'subtitle' => 'Premium capital builder', 'description' => 'Premium investment tier optimized for stronger portfolio compounding.', 'duration_days' => 60, 'min_amount' => 500, 'max_amount' => 4999, 'roi_percent' => 16, 'daily_profit_percent' => 0.25, 'featured' => true, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'star', 'order_index' => 3],
            ['code' => 'TESLA-04', 'slug' => 'model-y-momentum', 'name' => 'Model Y Momentum', 'subtitle' => 'Fast moving plan', 'description' => 'Momentum-driven Tesla plan for active investors.', 'duration_days' => 21, 'min_amount' => 150, 'max_amount' => 1499, 'roi_percent' => 10, 'daily_profit_percent' => 0.48, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'trending-up', 'order_index' => 4],
            ['code' => 'TESLA-05', 'slug' => 'cybertruck-launch', 'name' => 'Cybertruck Launch', 'subtitle' => 'High energy strategy', 'description' => 'A sharper plan themed around Tesla product launch volatility.', 'duration_days' => 14, 'min_amount' => 300, 'max_amount' => 2999, 'roi_percent' => 14, 'daily_profit_percent' => 0.91, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'truck', 'order_index' => 5],
            ['code' => 'TESLA-06', 'slug' => 'roadster-speed', 'name' => 'Roadster Speed', 'subtitle' => 'Aggressive growth', 'description' => 'Fast-cycle Tesla plan with a higher return target.', 'duration_days' => 10, 'min_amount' => 500, 'max_amount' => 5000, 'roi_percent' => 20, 'daily_profit_percent' => 2.00, 'featured' => false, 'risk_level' => 'high', 'category' => 'tesla', 'icon' => 'rocket', 'order_index' => 6],
            ['code' => 'TESLA-07', 'slug' => 'semi-logistics', 'name' => 'Semi Logistics', 'subtitle' => 'Transport expansion', 'description' => 'Tesla transport and logistics exposure for medium-term investors.', 'duration_days' => 30, 'min_amount' => 200, 'max_amount' => 3999, 'roi_percent' => 13, 'daily_profit_percent' => 0.43, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'route', 'order_index' => 7],
            ['code' => 'TESLA-08', 'slug' => 'megapack-energy', 'name' => 'Megapack Energy', 'subtitle' => 'Utility-scale power', 'description' => 'Invest in Tesla energy storage dynamics with a stable profile.', 'duration_days' => 90, 'min_amount' => 1000, 'max_amount' => 10000, 'roi_percent' => 24, 'daily_profit_percent' => 0.26, 'featured' => true, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'battery-charging', 'order_index' => 8],
            ['code' => 'TESLA-09', 'slug' => 'autopilot-ai', 'name' => 'Autopilot AI', 'subtitle' => 'AI intelligence stack', 'description' => 'Longer-term Tesla AI strategy focused on autonomous innovation.', 'duration_days' => 120, 'min_amount' => 750, 'max_amount' => 7499, 'roi_percent' => 28, 'daily_profit_percent' => 0.23, 'featured' => true, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'cpu', 'order_index' => 9],
            ['code' => 'TESLA-10', 'slug' => 'full-self-driving', 'name' => 'Full Self Driving', 'subtitle' => 'Autonomy growth plan', 'description' => 'Autonomous vehicle oriented growth plan with strong upside.', 'duration_days' => 45, 'min_amount' => 400, 'max_amount' => 3999, 'roi_percent' => 18, 'daily_profit_percent' => 0.40, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'car', 'order_index' => 10],
            ['code' => 'TESLA-11', 'slug' => 'supercharger-network', 'name' => 'Supercharger Network', 'subtitle' => 'Infrastructure income', 'description' => 'Electric vehicle infrastructure backed plan with recurring upside.', 'duration_days' => 60, 'min_amount' => 250, 'max_amount' => 4999, 'roi_percent' => 14, 'daily_profit_percent' => 0.23, 'featured' => false, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'plug-zap', 'order_index' => 11],
            ['code' => 'TESLA-12', 'slug' => 'dojo-compute', 'name' => 'Dojo Compute', 'subtitle' => 'High-performance compute', 'description' => 'Tesla compute and AI infrastructure exposure.', 'duration_days' => 75, 'min_amount' => 1000, 'max_amount' => 15000, 'roi_percent' => 26, 'daily_profit_percent' => 0.34, 'featured' => false, 'risk_level' => 'high', 'category' => 'tesla', 'icon' => 'brain-circuit', 'order_index' => 12],
            ['code' => 'TESLA-13', 'slug' => 'robotaxi-income', 'name' => 'Robotaxi Income', 'subtitle' => 'Future mobility income', 'description' => 'A future mobility plan centered on Tesla Robotaxi growth.', 'duration_days' => 90, 'min_amount' => 750, 'max_amount' => 9999, 'roi_percent' => 30, 'daily_profit_percent' => 0.33, 'featured' => true, 'risk_level' => 'high', 'category' => 'tesla', 'icon' => 'car-taxi-front', 'order_index' => 13],
            ['code' => 'TESLA-14', 'slug' => 'optimus-robotics', 'name' => 'Optimus Robotics', 'subtitle' => 'Humanoid automation', 'description' => 'Tesla robotics themed plan designed for innovation investors.', 'duration_days' => 180, 'min_amount' => 1500, 'max_amount' => 25000, 'roi_percent' => 36, 'daily_profit_percent' => 0.20, 'featured' => true, 'risk_level' => 'high', 'category' => 'tesla', 'icon' => 'bot', 'order_index' => 14],
            ['code' => 'TESLA-15', 'slug' => 'battery-pack', 'name' => 'Battery Pack', 'subtitle' => 'Energy storage exposure', 'description' => 'Battery production and storage exposure with steady compounding.', 'duration_days' => 30, 'min_amount' => 100, 'max_amount' => 2500, 'roi_percent' => 9, 'daily_profit_percent' => 0.30, 'featured' => false, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'battery', 'order_index' => 15],
            ['code' => 'TESLA-16', 'slug' => 'powerwall-reserve', 'name' => 'Powerwall Reserve', 'subtitle' => 'Residential energy', 'description' => 'Residential energy reserve plan for cautious investors.', 'duration_days' => 45, 'min_amount' => 200, 'max_amount' => 3500, 'roi_percent' => 11, 'daily_profit_percent' => 0.24, 'featured' => false, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'house', 'order_index' => 16],
            ['code' => 'TESLA-17', 'slug' => 'solar-roof', 'name' => 'Solar Roof', 'subtitle' => 'Clean energy plan', 'description' => 'Tesla solar infrastructure plan with renewable growth dynamics.', 'duration_days' => 60, 'min_amount' => 300, 'max_amount' => 6000, 'roi_percent' => 15, 'daily_profit_percent' => 0.25, 'featured' => false, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'sun', 'order_index' => 17],
            ['code' => 'TESLA-18', 'slug' => 'austin-gigafactory', 'name' => 'Austin Gigafactory', 'subtitle' => 'Manufacturing expansion', 'description' => 'Manufacturing expansion strategy tied to Tesla production scaling.', 'duration_days' => 60, 'min_amount' => 500, 'max_amount' => 8000, 'roi_percent' => 17, 'daily_profit_percent' => 0.28, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'factory', 'order_index' => 18],
            ['code' => 'TESLA-19', 'slug' => 'berlin-expansion', 'name' => 'Berlin Expansion', 'subtitle' => 'European production', 'description' => 'European gigafactory expansion with growth focused upside.', 'duration_days' => 90, 'min_amount' => 600, 'max_amount' => 9000, 'roi_percent' => 19, 'daily_profit_percent' => 0.21, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'globe', 'order_index' => 19],
            ['code' => 'TESLA-20', 'slug' => 'shanghai-scale', 'name' => 'Shanghai Scale', 'subtitle' => 'Asia manufacturing scale', 'description' => 'Asia-centered Tesla market scale plan with robust balance growth.', 'duration_days' => 75, 'min_amount' => 500, 'max_amount' => 10000, 'roi_percent' => 21, 'daily_profit_percent' => 0.28, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'building-2', 'order_index' => 20],
            ['code' => 'TESLA-21', 'slug' => 'nevada-lithium', 'name' => 'Nevada Lithium', 'subtitle' => 'Raw materials focus', 'description' => 'Lithium supply chain plan tied to battery production inputs.', 'duration_days' => 45, 'min_amount' => 350, 'max_amount' => 4500, 'roi_percent' => 12, 'daily_profit_percent' => 0.27, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'mine', 'order_index' => 21],
            ['code' => 'TESLA-22', 'slug' => 'california-core', 'name' => 'California Core', 'subtitle' => 'Core Tesla growth', 'description' => 'A core equity-like Tesla investment plan with broad exposure.', 'duration_days' => 120, 'min_amount' => 250, 'max_amount' => 12000, 'roi_percent' => 23, 'daily_profit_percent' => 0.19, 'featured' => true, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'map-pin', 'order_index' => 22],
            ['code' => 'TESLA-23', 'slug' => 'north-america-blue-chip', 'name' => 'North America Blue Chip', 'subtitle' => 'Institutional style', 'description' => 'Blue-chip style Tesla exposure for larger portfolios.', 'duration_days' => 180, 'min_amount' => 2000, 'max_amount' => 50000, 'roi_percent' => 40, 'daily_profit_percent' => 0.22, 'featured' => true, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'shield', 'order_index' => 23],
            ['code' => 'TESLA-24', 'slug' => 'europe-drive', 'name' => 'Europe Drive', 'subtitle' => 'Regional growth', 'description' => 'European market execution plan with strong stability.', 'duration_days' => 45, 'min_amount' => 250, 'max_amount' => 5000, 'roi_percent' => 13, 'daily_profit_percent' => 0.29, 'featured' => false, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'route', 'order_index' => 24],
            ['code' => 'TESLA-25', 'slug' => 'asia-surge', 'name' => 'Asia Surge', 'subtitle' => 'Emerging market capture', 'description' => 'Asia market surge exposure for Tesla business expansion.', 'duration_days' => 30, 'min_amount' => 300, 'max_amount' => 7000, 'roi_percent' => 15, 'daily_profit_percent' => 0.50, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'move-up-right', 'order_index' => 25],
            ['code' => 'TESLA-26', 'slug' => 'global-fleet', 'name' => 'Global Fleet', 'subtitle' => 'Worldwide transport theme', 'description' => 'A globally diversified Tesla fleet and mobility theme plan.', 'duration_days' => 90, 'min_amount' => 500, 'max_amount' => 15000, 'roi_percent' => 22, 'daily_profit_percent' => 0.24, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'earth', 'order_index' => 26],
            ['code' => 'TESLA-27', 'slug' => 'premium-ev', 'name' => 'Premium EV', 'subtitle' => 'High-end vehicle theme', 'description' => 'Premium Tesla EV focused plan for sophisticated investors.', 'duration_days' => 60, 'min_amount' => 1000, 'max_amount' => 10000, 'roi_percent' => 18, 'daily_profit_percent' => 0.30, 'featured' => false, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'badge-dollar-sign', 'order_index' => 27],
            ['code' => 'TESLA-28', 'slug' => 'sustainable-energy', 'name' => 'Sustainable Energy', 'subtitle' => 'Low carbon growth', 'description' => 'A sustainable energy plan aligned with Tesla’s green future.', 'duration_days' => 120, 'min_amount' => 400, 'max_amount' => 8000, 'roi_percent' => 20, 'daily_profit_percent' => 0.17, 'featured' => false, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'leaf', 'order_index' => 28],
            ['code' => 'TESLA-29', 'slug' => 'innovation-plus', 'name' => 'Innovation Plus', 'subtitle' => 'Technology upside', 'description' => 'Innovation plus plan for users seeking broad Tesla technology exposure.', 'duration_days' => 75, 'min_amount' => 600, 'max_amount' => 9000, 'roi_percent' => 25, 'daily_profit_percent' => 0.33, 'featured' => true, 'risk_level' => 'medium', 'category' => 'tesla', 'icon' => 'sparkles', 'order_index' => 29],
            ['code' => 'TESLA-30', 'slug' => 'vision-2030', 'name' => 'Vision 2030', 'subtitle' => 'Long horizon strategy', 'description' => 'A flagship Tesla long-horizon plan built around future growth.', 'duration_days' => 365, 'min_amount' => 5000, 'max_amount' => 100000, 'roi_percent' => 55, 'daily_profit_percent' => 0.15, 'featured' => true, 'risk_level' => 'low', 'category' => 'tesla', 'icon' => 'eye', 'order_index' => 30],
        ];

        foreach ($plans as $plan) {
            DB::table('investment_plans')->insert(array_merge($plan, [
                'created_at' => $now,
                'updated_at' => $now,
            ]));
        }
    }
};