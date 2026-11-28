import { Link } from '@inertiajs/react';

export default function Pagination({ pagination, routeName, routeParams = {} }) {
    if (!pagination || pagination.lastPage <= 1) {
        return null;
    }

    const { currentPage, lastPage, total } = pagination;
    const pages = Array.from({ length: lastPage }, (_, i) => i + 1);

    const buildUrl = (page) => {
        return route(routeName, { ...routeParams, page });
    };

    return (
        <div className="mt-6 flex flex-col items-center justify-between gap-4 border-t border-gray-200 pt-4 sm:flex-row dark:border-gray-700">
            <div className="text-sm text-gray-600 dark:text-gray-400">
                Pagina <span className="font-semibold text-gray-900 dark:text-gray-100">{currentPage}</span> van{' '}
                <span className="font-semibold text-gray-900 dark:text-gray-100">{lastPage}</span>{' '}
                ({total} records totaal)
            </div>

            <nav className="inline-flex items-center gap-1" aria-label="Pagination">
                {currentPage > 1 ? (
                    <Link
                        href={buildUrl(currentPage - 1)}
                        preserveScroll
                        className="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                    >
                        Vorige
                    </Link>
                ) : (
                    <span className="cursor-not-allowed rounded-md border border-gray-200 bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-400 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-500">
                        Vorige
                    </span>
                )}

                {pages.map((page) => (
                    <Link
                        key={page}
                        href={buildUrl(page)}
                        preserveScroll
                        className={`rounded-md border px-3 py-1.5 text-sm font-medium transition ${
                            page === currentPage
                                ? 'border-indigo-600 bg-indigo-600 text-white'
                                : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600'
                        }`}
                    >
                        {page}
                    </Link>
                ))}

                {currentPage < lastPage ? (
                    <Link
                        href={buildUrl(currentPage + 1)}
                        preserveScroll
                        className="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                    >
                        Volgende
                    </Link>
                ) : (
                    <span className="cursor-not-allowed rounded-md border border-gray-200 bg-gray-100 px-3 py-1.5 text-sm font-medium text-gray-400 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-500">
                        Volgende
                    </span>
                )}
            </nav>
        </div>
    );
}

