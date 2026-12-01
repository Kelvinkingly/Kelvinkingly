import Catalogue from './Catalogue';
import {getCatalogue} from './lib/cms';
export const dynamic='force-dynamic';
export default async function Page(){const {catalogue,source}=await getCatalogue();return <Catalogue data={catalogue} source={source}/>;}
