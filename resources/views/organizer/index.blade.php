@extends('user.master')

@section('title', 'Organizer Marketplace | FF Tournament')

<style>
    /* ============================
   MARKETPLACE HERO
============================ */

    .marketplace-hero {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    /* Title */
    .hero-title h3 {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 24px;
        font-weight: 800;
        color: #f8fafc;
        margin-bottom: 8px;
    }

    .hero-title h3 i {
        font-size: 27px;
    }

    .hero-title p {
        color: #94a3b8;
        font-size: 14px;
        margin: 0;
    }

    /* Search */
    .hero-search {
        width: 100%;
        max-width: 380px;
    }

    .hero-search form {
        display: flex;
        align-items: center;
        gap: 10px;
        background: #151d30;
        border: 1px solid #27334b;
        border-radius: 12px;
        padding: 6px 8px 6px 14px;
        transition: border-color 0.25s, box-shadow 0.25s;
    }

    .hero-search form:focus-within {
        border-color: #8b5cf6;
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.12);
    }

    .search-icon {
        color: #94a3b8;
        font-size: 17px;
        flex-shrink: 0;
    }

    .hero-search input {
        flex: 1;
        min-width: 0;
        width: 100%;
        border: none;
        outline: none;
        background: transparent;
        color: #f8fafc;
        font-size: 14px;
        padding: 9px 0;
    }

    .hero-search input::placeholder {
        color: #64748b;
    }

    .hero-search input::-webkit-search-cancel-button {
        cursor: pointer;
    }

    /* Search Button */
    .search-btn {
        border: none;
        outline: none;
        background: #8b5cf6;
        color: #fff;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        transition: 0.25s;
    }

    .search-btn:hover {
        background: #7542e8;
    }

    /* ============================
   TABLET
============================ */

    @media (max-width: 991px) {
        .marketplace-hero {
            gap: 20px;
        }

        .hero-title h3 {
            font-size: 21px;
        }

        .hero-search {
            max-width: 320px;
        }
    }

    /* ============================
   MOBILE
============================ */

    @media (max-width: 576px) {
        .marketplace-hero {
            flex-direction: column;
            align-items: stretch;
            gap: 18px;
        }

        .hero-title h3 {
            font-size: 19px;
            gap: 8px;
            margin-bottom: 6px;
        }

        .hero-title h3 i {
            font-size: 23px;
        }

        .hero-title p {
            font-size: 13px;
            line-height: 1.6;
        }

        .hero-search {
            max-width: 100%;
        }

        .hero-search form {
            padding: 5px 6px 5px 12px;
            border-radius: 10px;
            gap: 8px;
        }

        .hero-search input {
            font-size: 13px;
            padding: 9px 0;
        }

        .search-btn {
            padding: 9px 13px;
            font-size: 12px;
        }
    }

    /* Small mobile devices */
    @media (max-width: 360px) {
        .hero-title h3 {
            font-size: 17px;
        }

        .hero-title h3 i {
            font-size: 21px;
        }

        .search-btn {
            padding: 8px 10px;
        }
    }

    /* ===========================
    CARD DESIGN
    =========================== */
    .organizer-card {
        width: 100%;
        max-width: 18rem;
        overflow: hidden;
        border-radius: 12px;
    }

    .organizer-image {
        width: 100%;
        height: 120px;
        /* Image height smaller */
        object-fit: cover;
        object-position: center;
    }

    .organizer-card .card-body {
        padding: 15px;
    }
</style>
@section('content')

    {{-- HERO SECTION --}}
    <section class="container pt-4 pt-md-5 pb-3">
        <div class="marketplace-hero">

            {{-- Title --}}
            <div class="hero-title">
                <h3>
                    <i class="bi bi-shop text-primary"></i>
                    <span>ORGANIZER MARKETPLACE</span>
                </h3>
                <p>Find the best tournament organizers for your next event.</p>
            </div>

            {{-- Search --}}
            <div class="hero-search">
                <form action="" method="GET">
                    <i class="bi bi-search search-icon"></i>

                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search organizers..."
                        aria-label="Search organizers">

                    <button type="submit" class="search-btn">
                        Search
                    </button>
                </form>
            </div>

        </div>
    </section>


    {{-- ORGANIZER SECTION --}}
    <section class="container py-4 py-md-5">

        <div class="row g-3 g-md-4">

            @foreach ($organizers as $organizer)
                <div class="col-12 col-sm-6 col-md-4 col-lg-3">

                    <div class="card organizer-card h-100">

                        <img src="{{ $organizer->avatar
                            ? asset('storage/' . $organizer->avatar)
                            : 'https://placehold.co/100x100/202c43/ffffff?text=ORG' }}"
                            class="card-img-top organizer-image" alt="Organizer avatar">

                        <div class="card-body">

                            <h5 class="card-title">
                                {{ $organizer->name }}
                            </h5>

                            <h6 class="card-title">
                                {{ $organizer->in_game_name }}
                            </h6>

                            <p class="card-text">
                                UID: {{ $organizer->player_uid }}
                            </p>

                            <div class="d-flex flex-wrap gap-2">

                                <a href="{{ route('organizer.tournament.page', $organizer->account_id) }}"
                                    class="btn btn-primary btn-sm">
                                    Tournament
                                </a>

                                <a href="#" class="btn btn-primary btn-sm">
                                    Profile
                                </a>

                            </div>

                        </div>
                    </div>

                </div>
            @endforeach

        </div>

    </section>

@endsection
