import { useEffect, useState } from 'react';
import { ServerContext } from '@/state/server';
import { useStoreState } from '@/state/hooks';
import PageContentBlock from '@/elements/PageContentBlock';
import FlashMessageRender from '@/elements/FlashMessageRender';
import { FontAwesomeIcon } from '@fortawesome/react-fontawesome';
import { faClock, faRefresh } from '@fortawesome/free-solid-svg-icons';
import { Button } from '@/elements/button';
import http from '@/api/http';
import useFlash from '@/plugins/useFlash';
import classNames from 'classnames';

export function timeUntil(targetDate: Date | string) {
    const date = targetDate instanceof Date ? targetDate : new Date(targetDate);

    const now = new Date();
    const diffMs = date.getTime() - now.getTime();

    return {
        days: Math.floor(diffMs / (1000 * 60 * 60 * 24)),
        hours: Math.floor((diffMs / (1000 * 60 * 60)) % 24),
    };
}

export default () => {
    const [submitting, setSubmitting] = useState(false);
    const { clearFlashes, clearAndAddHttpError, addFlash } = useFlash();

    const uuid = ServerContext.useStoreState(state => state.server.data!.uuid);
    const renewalDate = ServerContext.useStoreState(state => state.server.data!.renewalDate);
    const getServer = ServerContext.useStoreActions(actions => actions.server.getServer);
    const threshold = useStoreState(state => state.everest.data?.billing?.renewal?.threshold ?? 7);

    useEffect(() => {
        clearFlashes('server:renewal');
    }, []);

    const renew = () => {
        setSubmitting(true);
        clearFlashes('server:renewal');

        http.post(`/api/client/servers/${uuid}/settings/renew`)
            .then(() => getServer(uuid))
            .then(() => {
                addFlash({
                    type: 'success',
                    key: 'server:renewal',
                    message: 'Your server has been successfully renewed.',
                });
            })
            .catch(error => {
                clearAndAddHttpError({ key: 'server:renewal', error });
            })
            .then(() => setSubmitting(false));
    };

    const remaining = renewalDate ? timeUntil(renewalDate) : null;
    const canRenew = remaining && remaining.days <= threshold;

    return (
        <PageContentBlock title={'Server Renewal'} showFlashKey={'server:renewal'}>
            <FlashMessageRender byKey={'server:renewal'} className={'mb-4'} />
            <div className={'grid grid-cols-1 md:grid-cols-2 gap-4'}>
                <div className={'bg-gray-700 rounded-lg p-6 shadow-md'}>
                    <h2 className={'text-xl font-bold text-gray-50 mb-4'}>Renewal Status</h2>
                    {!renewalDate ? (
                        <p className={'text-gray-300'}>
                            This server does not have a renewal date and is not subject to expiration.
                        </p>
                    ) : (
                        <div>
                            <div className={'flex items-center gap-4 mb-4'}>
                                <div className={'bg-gray-800 p-4 rounded-lg flex items-center justify-center'}>
                                    <FontAwesomeIcon icon={faClock} className={'text-3xl text-gray-400'} />
                                </div>
                                <div>
                                    <p className={'text-sm text-gray-400 uppercase font-bold'}>Time Remaining</p>
                                    <p
                                        className={classNames(
                                            'text-2xl font-semibold',
                                            remaining && remaining.days <= 3 ? 'text-red-400' : 'text-gray-50'
                                        )}
                                    >
                                        {remaining ? `${remaining.days} Days, ${remaining.hours} Hours` : 'Expired'}
                                    </p>
                                </div>
                            </div>
                            <p className={'text-sm text-gray-400'}>
                                Your server is set to expire on {new Date(renewalDate).toLocaleString()}. You can renew your server for free when there is {threshold} days or less remaining.
                            </p>
                        </div>
                    )}
                </div>
                
                {renewalDate && (
                    <div className={'bg-gray-700 rounded-lg p-6 shadow-md flex flex-col justify-between'}>
                        <div>
                            <h2 className={'text-xl font-bold text-gray-50 mb-4'}>Renew Server</h2>
                            <p className={'text-gray-300 mb-6'}>
                                Prevent your server from being suspended and deleted by renewing it. It is completely free.
                            </p>
                        </div>
                        <div className={'flex justify-end'}>
                            <Button
                                color={'primary'}
                                size={Button.Sizes.Large}
                                disabled={submitting || !canRenew}
                                onClick={renew}
                            >
                                <FontAwesomeIcon icon={faRefresh} className={classNames('mr-2', { 'animate-spin': submitting })} />
                                Renew Now
                            </Button>
                        </div>
                    </div>
                )}
            </div>
        </PageContentBlock>
    );
};
