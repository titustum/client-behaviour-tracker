<?php

namespace App\Filament\Resources\BehaviourReports\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class BehaviourReportForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Client Behaviour Form')
                ->columns(2)
                ->columnSpanFull()
                ->schema([

                    // Hidden: current staff (user_id)
                    Hidden::make('user_id')
                        ->default(fn () => Auth::id()),

                    // 1. Select Assigned Client
                    Select::make('client_id')
                        ->label('Select Client')
                        ->options(fn () => 
                            \App\Models\Client::join('assignments', 'clients.id', '=', 'assignments.client_id')
                                ->where('assignments.user_id', Auth::id())
                                ->select('clients.id', 'clients.name')
                                ->pluck('clients.name', 'clients.id')
                        )
                        ->searchable()
                        ->required()
                        ->reactive(),
                    
                    // 1b. If "Other" client
                    TextInput::make('client_other')
                        ->label('Other Client Name')
                        ->visible(fn ($get) => $get('client_id') === 'other'),

                    // 2. Date
                    DatePicker::make('report_date')
                        ->label("1. Report Date")
                        ->default(now())
                        ->required(),

                    // 3. Staff Name (optional override)
                    TextInput::make('employee_name')
                        ->label('2. Support Employee Name')
                        ->default(fn () => Auth::user()?->name)
                        ->required(),

                    // 4. Behaviour Occurred?
                    Toggle::make('behaviour_occurred')
                        ->label('3. Did the client display behaviours of concern?')
                        ->reactive()
                        ->required(),

                    // 5. When did it occur?
                    Select::make('time_of_day')
                        ->label('4. When did the behaviour occur?')
                        ->options([
                            'earlyMorning' => 'Early Morning - 12am-6am',
                            'morning' => 'Morning - 6am-11am',
                            'afternoon' => 'Afternoon - 1pm-6pm',
                            'evening' => 'Evening - 6pm-12am',
                        ])
                        ->visible(fn ($get) => $get('behaviour_occurred'))
                        ->required(fn ($get) => $get('behaviour_occurred'))
                        ->reactive(),

                    // 6. Location
                    Select::make('location')
                        ->label('5. Where did the behaviour occur?')
                        ->options([
                            'home' => 'At home',
                            'community' => 'In the community',
                            'car' => 'In the car',
                            'other' => 'Other',
                        ])
                        ->visible(fn ($get) => $get('behaviour_occurred'))
                        ->required(fn ($get) => $get('behaviour_occurred'))
                        ->reactive(),
                    
                    TextInput::make('location_other')
                        ->label('Other Location')
                        ->visible(fn ($get) => $get('location') === 'other'),

                    // 7. Behaviour Type
                    Select::make('behaviour_type')
                        ->label('6. What is the behaviour of concern?')
                        ->options([
                            'verbal' => 'Verbal aggression - yelling/screaming/swearing',
                            'physical' => 'Physical aggression - kicking, punching',
                            'property' => 'Property damage',
                            'substance' => 'Harm to self - Substance Use',
                            'wandering' => 'Harm to self - Wandering/leaving placement',
                            'other' => 'Other',
                        ])
                        ->visible(fn ($get) => $get('behaviour_occurred'))
                        ->required(fn ($get) => $get('behaviour_occurred'))
                        ->reactive(),

                    TextInput::make('behaviour_type_other')
                        ->label('Other Behaviour')
                        ->visible(fn ($get) => $get('behaviour_type') === 'other'),

                    // 8. Trigger
                    Select::make('trigger')
                        ->label('7. What triggered the behaviour?')
                        ->options([
                            'routineChange' => 'Change in routine',
                            'newEnvironment' => 'New/unfamiliar environments',
                            'loud' => 'Loud or overstimulating environments',
                            'instruction' => 'Instruction or demand given',
                            'unwell' => 'Feeling unwell or in pain',
                            'anxiety' => 'High levels of anxiety',
                            'other' => 'Other',
                        ])
                        ->visible(fn ($get) => $get('behaviour_occurred'))
                        ->required(fn ($get) => $get('behaviour_occurred'))
                        ->reactive(),

                    TextInput::make('trigger_other')
                        ->label('Other Trigger')
                        ->visible(fn ($get) => $get('trigger') === 'other'),

                    // 9. Outcome
                    Select::make('outcome')
                        ->label('8. What occurred after the behaviour?')
                        ->options([
                            'itemGranted' => 'Access to an item or activity was granted',
                            'attention' => 'Social connection/attention was received',
                            'sensory' => 'Sensory was achieved or removed',
                            'escape' => 'Escaped from a demand, task, or activity',
                            'other' => 'Other',
                        ])
                        ->visible(fn ($get) => $get('behaviour_occurred'))
                        ->required(fn ($get) => $get('behaviour_occurred'))
                        ->reactive(),

                    TextInput::make('outcome_other')
                        ->label('Other Outcome')
                        ->visible(fn ($get) => $get('outcome') === 'other'),

                    // 10. Overnight Status
                    Select::make('overnight_status')
                        ->label('9. Overnight Reporting - Was the client up overnight?')
                        ->options([
                            'yes' => 'Yes',
                            'no' => 'No',
                            'other' => 'Other',
                        ])
                        ->required()
                        ->reactive(),

                    TextInput::make('overnight_other')
                        ->label('Explain Overnight Status')
                        ->visible(fn ($get) => $get('overnight_status') === 'other'),

                    // 11. Overnight Notes
                    Textarea::make('overnight_notes')
                        ->label('10. Overnight Report (Times, prompts, interactions, etc.)')
                        ->columnSpanFull()
                        ->required(),

                ]),
        ]);
    }
}
